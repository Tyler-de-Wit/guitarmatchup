<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.inc.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Authors</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main id="manage-authors-main">
        <h1>Manage Authors</h1>

        <div id="edit-authors">
            <p><a href="?add">Add new author</a></p>
            <table>
                <thead>
                    <th>Authors</th>
                    <th></th>
                    <th>Edit</th>
                    <th>Delete</th>
                </thead>
                <tbody>
                    <?php foreach ($authors as $author): ?>
                    <tr>
                        <form action="" method="post">
                            <td><?php htmlout($author['name']); ?></td>
                            <td><input type="hidden" name="id" value="<?php echo $author['id']; ?>"></td>
                            <td><input type="submit" name="action" value="Edit"></td>
                            <td><input type="submit" name="action" value="Delete" id="delete"></td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="logout-buttons">
            <p><a href="..">Return to WGMS home</a></p>
            <?php include '../logout.inc.html.php'; ?>
        </div>
    </main>
</body>
</html>
