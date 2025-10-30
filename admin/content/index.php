<?php
$pathaccess = '/includes/access.inc.php';
$pathdb = '/includes/db.inc.php';

require_once $_SERVER['DOCUMENT_ROOT'] . $pathaccess;

if (!userIsLoggedIn())
{
	include '../login.html.php';
	exit();
}

if (!userHasRole('Content Editor'))
{
	$error = 'Only Content Editors may access this page.';
	include '../accessdenied.html.php';
	exit();
}

// Upload to database
if (isset($_POST['action']) and $_POST['action'] == 'upload')
{
    // Bail out if the file isn't really an upload
    if (!is_uploaded_file($_FILES['upload']['tmp_name']))
    {
        $error = 'There was no file uploaded!';
        include 'error.html.php';
        exit();
    }
    elseif (empty($_POST['desc'])) 
    {
        $error = 'There was no file description set!';
        include 'error.html.php';
        exit();
    }
    elseif (empty($_POST['title'])) 
    {
        $error = 'There was no guitar title set!';
        include 'error.html.php';
        exit();
    }
    elseif (empty($_POST['information'])) 
    {
        $error = 'There was no guitar information set!';
        include 'error.html.php';
        exit();
    }

    $uploadfile = $_FILES['upload']['tmp_name'];
    $uploadname = $_FILES['upload']['name'];
    $uploadtype = $_FILES['upload']['type'];
    $uploaddesc = $_POST['desc'];
    $uploaddata = file_get_contents($uploadfile);

    include $_SERVER['DOCUMENT_ROOT'] . $pathdb;

    // Replace spaces in the image file name with hyphens
    $uploadname = str_replace(' ', '-', $uploadname);
    // Removes commas in the image file name
    $uploadname = str_replace(',', '', $uploadname);

    // Upload guitar information to database
    try
    {
        $sql = 'INSERT INTO guitar SET
            guitartitle = :guitartitle,
            guitarinformation = :guitarinformation,
            guitardate = CURDATE(),
            filename = :filename,
            mimetype = :mimetype,
            description = :description,
            filedata = :filedata';
        $s = $pdo->prepare($sql);
        $s->bindValue(':guitartitle', $_POST['title']);
        $s->bindValue(':guitarinformation', $_POST['information']);
        $s->bindValue(':filename', $uploadname);
        $s->bindValue(':mimetype', $uploadtype);
        $s->bindValue(':description', $uploaddesc);
        $s->bindValue(':filedata', $uploaddata);
        $s->execute();
    }
    catch (PDOException $e)
    {
        $error = 'Database error storing file!';
        include 'error.html.php';
        exit();
    }

    header('Location: .');
    exit();
}

// Download Image
if (isset($_GET['action']) and ($_GET['action'] == 'view' or $_GET['action'] == 'download') and isset($_GET['id']))
{
    include $_SERVER['DOCUMENT_ROOT'] . $pathdb;

    try
    {
        $sql = 'SELECT filename, mimetype, filedata
            FROM guitar
            WHERE id = :id';
        $s = $pdo->prepare($sql);
        $s->bindValue(':id', $_GET['id']);
        $s->execute();
    }
    catch (PDOException $e)
    {
        $error = 'Database error fetching requested file.';
        include 'error.html.php';
        exit();
    }

    $file = $s->fetch();
    if (!$file)
    {
        $error = 'File with specified ID not found in the database!';
        include 'error.html.php';
        exit();
    }

    $filename = $file['filename'];
    $mimetype = $file['mimetype'];
    $filedata = $file['filedata'];
    $disposition = 'inline';

    if ($_GET['action'] == 'download')
    {
        $mimetype = 'application/octet-stream';
        $disposition = 'attachment';
    }

    // Content-type must come before Content-disposition
    header('Content-length: ' . strlen($filedata));
    header("Content-type: $mimetype");
    header("Content-disposition: $disposition; filename=$filename");

    echo $filedata;
    exit();
}

// Delete Guitar Content
if (isset($_POST['action']) and $_POST['action'] == 'delete' and isset($_POST['id']))
{
    include $_SERVER['DOCUMENT_ROOT'] . $pathdb;

    try
    {
        $sql = 'DELETE FROM guitar
            WHERE id = :id';
        $s = $pdo->prepare($sql);
        $s->bindValue(':id', $_POST['id']);
        $s->execute();
    }
    catch (PDOException $e)
    {
        $error = 'Database error deleting requested file.';
        include 'error.html.php';
        exit();
    }

    header('Location: .');
    exit();
}

include $_SERVER['DOCUMENT_ROOT'] . $pathdb;

try
{
    $result = $pdo->query(
        'SELECT id, guitartitle, guitarinformation, filename, mimetype, description FROM guitar');
}
catch (PDOException $e)
{
    $error = 'Database error fetching stored files.';
    include 'error.html.php';
    exit();
}

$guitars = array();
foreach ($result as $row)
{
    $guitars[] = array(
        'id' => $row['id'],
        'guitartitle' => $row['guitartitle'],
        'guitarinformation' => $row['guitarinformation'],
        'filename' => $row['filename'],
        'mimetype' => $row['mimetype'],
        'description' => $row['description']);
}

include 'form.html.php';
