<!DOCTYPE html> 
<html lang="en-au">
<head>
    <meta charset="utf-8">
    <title>List of Form Submissions</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main id="form-submissions-main">
        <h1>Here are all the form submissions</h1>

        <div id="logout-buttons">
            <p><a href="..">Return to WGMS home</a></p>
            <?php include '../logout.inc.html.php'; ?>
        </div>

        <?php foreach ($submissions as $submission): ?>

        <form action="?deletejoke" method="post">
            <blockquote>
                <p>
                    <input type="hidden" name="id" value="<?php echo $submission['id']; ?>">
                    <span>First Name:</span>
                    <?php echo htmlspecialchars($submission['firstName'], ENT_QUOTES, 'UTF-8'); ?>
                    <br>

                    <span>Last Name:</span>
                    <?php echo htmlspecialchars($submission['lastName'], ENT_QUOTES, 'UTF-8'); ?>
                    <br>

                    <span>Phone Number:</span>
                    <?php echo htmlspecialchars($submission['phoneNumber'], ENT_QUOTES, 'UTF-8'); ?>
                    <br>

                    <span>Email:</span>
                    <?php echo htmlspecialchars($submission['email'], ENT_QUOTES, 'UTF-8'); ?>
                    <br>

                    <span>Contact Reason:</span>
                    <?php echo htmlspecialchars($submission['contactReason'], ENT_QUOTES, 'UTF-8'); ?>
                    <br>

                    <span>Contact Message:</span>
                    <?php echo htmlspecialchars($submission['contactMessage'], ENT_QUOTES, 'UTF-8'); ?>
                    <br>

                    <input type="submit" value="Delete">
                </p>
            </blockquote>
        </form>
        
        <?php endforeach; ?>
    </main>
</body>
</html>
