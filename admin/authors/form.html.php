<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.inc.php'; ?>
	
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php htmlout($pageTitle); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main id="edit-authors-main">
        <h1><?php htmlout($pageTitle); ?></h1>

        <form action="?<?php htmlout($action); ?>" method="post">
            <!-- Name -->
            <div>
                <label for="name">Name: 
                    <input type="text" name="name" id="name" value="<?php htmlout($name); ?>">
                </label>
            </div>

            <!-- Email -->
            <div>
                <label for="email">Email: 
                    <input type="text" name="email" id="email" value="<?php htmlout($email); ?>">
                </label>
            </div>

            <!-- Password -->
            <div>
                <label for="password">Set password: 
                    <input type="password" name="password" id="password">
                </label>
            </div>

            <!-- Roles -->
            <fieldset>
                <legend>Roles:</legend><!-- The id attribute can’t contain spaces. We therefore have to go a little out of our way to generate a unique number for each role. Instead of using a foreach loop to step through our array of roles, we use an old-fashioned for loop - Page 304 -->
                <?php for ($i = 0; $i < count($roles); $i++): ?>
                <div>
                    <label for="role<?php echo $i; ?>">
                        <input type="checkbox" 
                            name="roles[]" 
                            id="role<?php echo $i; ?>" 
                            value="<?php htmlout($roles[$i]['id']); ?>"
                            <?php if ($roles[$i]['selected']) {echo ' checked';}?>>
                            <?php htmlout($roles[$i]['id']); ?>
                    </label>
                    <p>
                        :
                        <?php htmlout($roles[$i]['description']); ?>
                    </p>
                </div>
                <?php endfor; ?>
            </fieldset>

            <!-- Submit -->
            <div id="submit-button">
                <input type="hidden" name="id" value="<?php htmlout($id); ?>">
                <input type="submit" value="<?php htmlout($button); ?>">
            </div>
        </form>
    </main>
</body>
</html>
