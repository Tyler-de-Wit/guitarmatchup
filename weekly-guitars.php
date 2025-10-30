<?php
include $_SERVER['DOCUMENT_ROOT'] . '/includes/db.inc.php';

// Download Image
if (isset($_GET['action']) and ($_GET['action'] == 'view' or $_GET['action'] == 'download') and isset($_GET['id']))
{
    include $_SERVER['DOCUMENT_ROOT'] . '/includes/db.inc.php';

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
        include 'includes/error.html.php';
        exit();
    }

    $file = $s->fetch();
    if (!$file)
    {
        $error = 'File with specified ID not found in the database!';
        include 'includes/error.html.php';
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

// Query database to build content array
try
{
    $result = $pdo->query(
        'SELECT id, guitartitle, guitarinformation FROM guitar');
}
catch (PDOException $e)
{
    $error = 'Database error fetching stored files.';
    include 'includes/error.html.php';
    exit();
}

$guitars = array();
foreach ($result as $row)
{
    $guitars[] = array(
        'id' => $row['id'],
        'guitartitle' => $row['guitartitle'],
        'guitarinformation' => $row['guitarinformation']);
}

// Templates
include 'template/template.php';

include 'template/head.php';

include 'template/nav.php';

include 'content/weekly-guitars-content.php';

include 'template/footer.php';
