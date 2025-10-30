<?php include_once $_SERVER['DOCUMENT_ROOT'] .'/includes/helpers.inc.php'; ?>

<!-- Main -->
<main id="weekly-guitars-main">

    <?php if (count($guitars) > 0): ?>
    
    <!-- Guitars Table -->
    <?php foreach($guitars as $g): ?>
    <aside id="weekly-guitar">

        <!-- Guitar Image -->
        <aside class="guitar-image">
            <a href="?action=view&amp;id=<?php htmlout($g['id']); ?>">
                <img src="?action=view&amp;id=<?php htmlout($g['id']); ?>" alt="<?php htmlout($g['guitartitle']); ?>">
            </a>
        </aside>

        <!-- Guitar Title -->
        <aside class="guitar-title">
            <h2>Title</h2>
            <p><?php htmlout($g['guitartitle']); ?></p>
        </aside>

        <hr>

        <!-- Guitar Information -->
        <aside class="guitar-information">
            <h2>Description</h2>
            <?php markdownout($g['guitarinformation']); ?>
        </aside>

        <hr>

    </aside>
    <?php endforeach; ?>

    <?php endif; ?>
</main>