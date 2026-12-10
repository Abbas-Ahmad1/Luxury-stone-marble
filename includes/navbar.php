<?php
// Sticky navbar. Stage 1: section links point at anchors on index.php;
// full about/services/projects/gallery pages arrive in Stages 2–3.
$otherLang = ($lang === 'ar') ? 'en' : 'ar';
?>
<header class="site-navbar sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark" aria-label="<?php echo e(t('menu')); ?>">
        <div class="container">
            <a class="navbar-brand brand" href="index.php">
                <?php $siteLogo = site_setting('logo', ''); ?>
                <?php if ($siteLogo !== ''): ?>
                    <img src="<?php echo e($siteLogo); ?>" alt="<?php echo e(t('site_name')); ?>" style="height:44px;width:auto;border-radius:8px;">
                <?php else: ?>
                    <span class="brand-mark"><i class="fa-solid fa-gem" aria-hidden="true"></i></span>
                <?php endif; ?>
                <span class="brand-text">
                    <span class="brand-name"><?php echo e(t('site_name')); ?></span>
                    <span class="brand-tagline"><?php echo e(t('site_tagline')); ?></span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="<?php echo e(t('menu')); ?>">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><?php echo e(t('nav_home')); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php"><?php echo e(t('nav_about')); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php"><?php echo e(t('nav_services')); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="projects.php"><?php echo e(t('nav_projects')); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php"><?php echo e(t('nav_gallery')); ?></a></li>
                </ul>
                <a class="btn btn-gold lang-switch" href="<?php echo e(url_with_lang($otherLang)); ?>">
                    <i class="fa-solid fa-globe" aria-hidden="true"></i> <?php echo e(t('lang_switch')); ?>
                </a>
            </div>
        </div>
    </nav>
</header>
