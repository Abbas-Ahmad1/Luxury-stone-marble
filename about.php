<?php
/**
 * About page — separate standalone page.
 * No invented company history or certifications — all descriptive text
 * is clearly marked editable placeholder until the owner supplies the
 * final copy.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$services = $home['services'];
$aboutTitle = site_setting($lang === 'ar' ? 'about_title_ar' : 'about_title_en', t('about_page_title'));
$aboutText = site_setting($lang === 'ar' ? 'about_text_ar' : 'about_text_en', t('about_text'));
$aboutImage = site_setting('about_image', IMG_ABOUT);
$pageTitle = $aboutTitle . ' | ' . t('site_name');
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
                        <img src="<?php echo e($aboutImage); ?>" alt="<?php echo e($aboutTitle); ?>" loading="lazy" class="img-fluid">
                        <span class="about-frame" aria-hidden="true"></span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h1 class="section-title"><?php echo e($aboutTitle); ?></h1>
                    <p><?php echo e(t('about_page_intro')); ?></p>
                    <p><?php echo e($aboutText); ?></p>
                    <p class="text-muted small"><?php echo e(t('about_note')); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Highlights — 4 real services from the database (no invented content) -->
    <section class="section">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('about_highlights_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('about_highlights_subtitle')); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach (array_slice($services, 0, 4) as $service): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <article class="uni-card service-card reveal h-100">
                        <div class="uni-media">
                            <a href="service-details.php?id=<?php echo (int) $service['id']; ?>">
                                <img src="<?php echo e(image_url($service['image'] ?? '', 'assets/img/placeholder-service-marble.svg')); ?>" alt="<?php echo e(loc_title($service)); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder-service-marble.svg';">
                            </a>
                            <span class="uni-badge"><?php echo e(t('service_badge')); ?></span>
                        </div>
                        <div class="uni-body">
                            <h3 class="uni-title h5"><i class="<?php echo e($service['icon'] ?? service_icon((int) $service['id'])); ?>" aria-hidden="true"></i> <?php echo e(loc_title($service)); ?></h3>
                            <p class="uni-desc"><?php echo e(loc_desc($service)); ?></p>
                            <p class="uni-meta"><span><?php echo e(t('card_status')); ?>: <?php echo e(ucfirst($service['status'] ?? 'published')); ?></span></p>
                            <a class="uni-btn" href="service-details.php?id=<?php echo (int) $service['id']; ?>"><?php echo e(t('services_view_details')); ?> &rarr;</a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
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
