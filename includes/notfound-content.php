<?php
// Shared 404 body fragment. Used by 404.php and by detail pages when a
// service/project record is missing. Expects header + navbar already loaded
// (or 404.php, which loads them). Sends no headers itself.
?>
<main>
    <section class="section notfound-section">
        <div class="container text-center">
            <p class="notfound-number" aria-hidden="true">404</p>
            <h1 class="section-title"><?php echo e(t('notfound_heading')); ?></h1>
            <p class="text-muted"><?php echo e(t('notfound_text')); ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a class="btn btn-gold" href="index.php"><?php echo e(t('notfound_home')); ?></a>
                <button type="button" class="btn btn-outline-dark" onclick="history.back();"><?php echo e(t('notfound_back')); ?></button>
            </div>
        </div>
    </section>
</main>
