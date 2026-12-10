<?php
/**
 * About page (Stage 3, new).
 * Expanded version of the homepage About section. No invented company
 * history or certifications — all descriptive text is clearly marked
 * editable placeholder until the owner supplies the final copy.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$services = $home['services'];
$pageTitle = t('about_page_title') . ' | ' . t('site_name');
$pageDescription = t('about_page_intro');

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image reveal">
                        <img src="<?php echo e(IMG_ABOUT); ?>" alt="<?php echo e(t('about_title')); ?>" loading="lazy" class="img-fluid">
                        <span class="about-frame" aria-hidden="true"></span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h1 class="section-title"><?php echo e(t('about_page_title')); ?></h1>
                    <p><?php echo e(t('about_page_intro')); ?></p>
                    <p><?php echo e(t('about_text')); ?></p>
                    <p class="text-muted small"><?php echo e(t('about_note')); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-beige">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2 class="section-title"><?php echo e(t('about_page_approach_title')); ?></h2>
                    <p><?php echo e(t('about_page_approach_text')); ?></p>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title"><?php echo e(t('about_page_values_title')); ?></h2>
                    <ul class="about-points">
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('about_point_quality')); ?></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('about_point_craft')); ?></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('about_point_satisfaction')); ?></li>
                    </ul>
                </div>
            </div>
            <div class="text-center mt-5">
                <a class="btn btn-gold" href="services.php"><?php echo e(t('about_cta')); ?></a>
                <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#quote-modal">
                    <?php echo e(t('hero_cta_quote')); ?>
                </button>
            </div>
        </div>
    </section>
</main>

<?php
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
