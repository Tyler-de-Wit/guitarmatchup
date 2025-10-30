<?php
include $_SERVER['DOCUMENT_ROOT'] . '/includes/db.inc.php';

// Submit form fields to database
if (isset($_POST['action']) and $_POST['action'] == 'upload') 
{
    try
    {
        $sql = 'INSERT INTO contact SET
            firstname = :firstName,
            lastname = :lastName,
            phonenumber = :phoneNumber,
            email = :email,
            contactreason = :contactReason,
            contactmessage = :contactMessage';
        $s = $pdo->prepare($sql);
        $s->bindValue(':firstName', $_POST['firstName']);
        $s->bindValue(':lastName', $_POST['lastName']);
        $s->bindValue(':phoneNumber', $_POST['phoneNumber']);
        $s->bindValue(':email', $_POST['email']);
        $s->bindValue(':contactReason', $_POST['contactReason']);
        $s->bindValue(':contactMessage', $_POST['textArea']);
        $s->execute();
    }
    catch (PDOException $e)
    {
        $error = 'Error adding data to database. ' . $e->getMessage();
        include 'includes/error.html.php';
        exit();
    }

    header('Location: contact-us.php');
    exit();
}

// Templates
include 'template/template.php';

include 'template/head.php';

include 'template/nav.php';

include 'content/contact-us-content.html';

include 'template/footer.php';
