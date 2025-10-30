<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/access.inc.php';

if (!userIsLoggedIn())
{
	include 'login.html.php';
	exit();
}
?>

<!DOCTYPE html>
<html lang="en-au">
<head>
    <meta charset="utf-8">
    <title>GuitarMatchup CMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main id="admin-home-page-main">
        <h1>Weekly Guitar Management System</h1>
        <ul>
            <li><a href="content/">Manage Content</a></li>
            <li><a href="authors/">Manage Authors</a></li>
            <li><a href="contact-form/">Manage Contact Form Submissions</a></li>
        </ul>
        <?php include 'logout.inc.html.php'; ?>
    </main>
</body>
</html>
