<?php include_once $_SERVER['DOCUMENT_ROOT'] .'/includes/helpers.inc.php'; ?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Guitar Content</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main id="content-form-main">
        <h1>Weekly Guitar Content</h1>

        <!-- Guitars Table -->
        <?php if (count($guitars) > 0): ?>
        <table id="guitars-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guitar Title</th>
                    <th>Guitar Information</th>
                    <th>Filename</th>
                    <th>Thumbnail</th>
                    <th>File Type</th>
                    <th>Description</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php $id = 0; ?>
                <?php foreach($guitars as $g): ?>
                <?php $id = $id + 1; ?>
                <tr>
                    <!-- ID -->
                    <td>
                        <?php htmlout($id); ?>
                    </td>

                    <!-- Guitar Title -->
                    <td>
                        <?php htmlout($g['guitartitle']); ?>
                    </td>

                    <!-- Guitar Information -->
                    <td>
                        <?php htmlout($g['guitarinformation']); ?>
                    </td>

                    <!-- Filename -->
                    <td>
                        <a href="?action=view&amp;id=<?php htmlout($g['id']); ?>">
                            <?php htmlout($g['filename']); ?>
                        </a>
                    </td>

                    <!-- Thumbnail -->
                    <td>
                        <a href="?action=view&amp;id=<?php htmlout($g['id']); ?>">
                            <img src="?action=view&amp;id=<?php htmlout($g['id']); ?>">
                        </a>
                    </td>

                    <!-- File Type -->
                    <td>   
                        <?php htmlout($g['mimetype']); ?>
                    </td>

                    <!-- Description -->
                    <td>
                        <?php htmlout($g['description']); ?>
                    </td>

                    <!-- Delete -->
                    <td>
                        <form action="" method="post">
                            <div>
                                <input type="hidden" name="action" value="delete"/>
                                <input type="hidden" name="id" value="<?php htmlout($g['id']); ?>"/>
                                <input type="submit" value="Delete"/>
                            </div>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php endif; ?>

        <!-- Upload Content Form -->
        <div id="content-upload-form">
            <form action="" method="post" enctype="multipart/form-data" id="contentForm">
                <div>
                    <label for="title">Guitar Title:
                        <input type="text" id="title" name="title">
                    </label>
                </div>
                <div>
                    <label for="information">Guitar Information:
                        <textarea type="text" id="information" name="information"></textarea>
                    </label>
                </div>
                <div>
                    <label for="upload">Upload File:
                        <input type="file" id="upload" name="upload">
                    </label>
                </div>
                <div>
                    <label for="desc">File Description:
                        <input type="text" id="desc" name="desc" maxlength="255">
                    </label>
                </div>
                <div>
                    <p>Please fill out all fields</p>
                    <p>Images positioned vertically work best</p>
                </div>
                <div>
                    <input type="hidden" name="action" value="upload">
                    <input type="submit" value="Upload">
                </div>
            </form>
        </div>

        <div id="logout-buttons">
            <p><a href="..">Return to WGMS home</a></p>
            <?php include '../logout.inc.html.php'; ?>
        </div>
        
    </main>
</body>
</html>
