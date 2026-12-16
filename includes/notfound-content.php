<?php
// Shared 404 body fragment. Used by 404.php and by detail pages when a
// service/project record is missing. Expects header + navbar already loaded.
// Sends no headers itself (callers send http_response_code(404) first).
// Home link is base-url aware (works at localhost/marble AND on the live
// domain root) — never hardcode a localhost URL here.
$notfoundHome = base_url() . '/index.php';
$siteLogo404 = function_exists('site_setting') ? site_setting('logo', '') : '';
?>
<main>
    <section class="section notfound-section">
        <div class="container text-center">
            <div class="notfound-brand">
                <?php if ($siteLogo404 !== ''): ?>
                    <img class="brand-logo" src="<?php echo e(image_url($siteLogo404, 'assets/favicon.svg')); ?>" alt="<?php echo e(t('site_name')); ?>">
                <?php else: ?>
                    <span class="brand-mark"><i class="fa-solid fa-gem" aria-hidden="true"></i></span>
                <?php endif; ?>
                <span class="notfound-brand-text">
                    <span class="notfound-brand-name"><?php echo e(t('site_name')); ?></span>
                    <span class="notfound-brand-tagline"><?php echo e(t('site_tagline')); ?></span>
                </span>
            </div>
            <p class="notfound-number" aria-hidden="true">404</p>
            <h1 class="notfound-heading"><?php echo e(t('notfound_heading')); ?></h1>
            <p class="notfound-text"><?php echo e(t('notfound_text')); ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a class="btn btn-gold" href="<?php echo e($notfoundHome); ?>"><?php echo e(t('notfound_home')); ?></a>
                <button type="button" class="btn btn-outline-dark"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '<?php echo e($notfoundHome); ?>'; }"><?php echo e(t('notfound_back')); ?></button>
            </div>
        </div>
    </section>
</main>
