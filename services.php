<?php
/**
 * All services page (Stage 3, new).
 * Lists every published service from MySQL (demo fallback) with
 * cards linking to service-details.php.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$services = $home['services'];
$pageTitle = t('services_title') . ' | ' . t('site_name');

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <div class="section-head text-center">
                <h1 class="section-title"><?php echo e(t('services_title')); ?></h1>
                <p class="section-subtitle"><?php echo e(t('services_page_subtitle')); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach ($services as $service): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <article class="uni-card service-card reveal h-100">
                        <div class="uni-media">
                            <a href="service-details.php?id=<?php echo (int) $service['id']; ?>">
                                <img src="<?php echo e(image_url($service['image'] ?? '', 'assets/img/placeholder-service-marble.svg')); ?>" alt="<?php echo e(loc_title($service)); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder-service-marble.svg';">
                            </a>
                            <span class="uni-badge"><?php echo e(t('service_badge')); ?></span>
                            <?php if (!empty($service['demo'])): ?>
                            <span class="demo-badge"><?php echo e(t('demo_badge')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="uni-body">
                            <h2 class="uni-title h5"><i class="<?php echo e($service['icon'] ?? service_icon((int) $service['id'])); ?>" aria-hidden="true"></i> <?php echo e(loc_title($service)); ?></h2>
                            <p class="uni-desc"><?php echo e(loc_desc($service)); ?></p>
                            <p class="uni-meta">
                                <span><?php echo e(t('card_status')); ?>: <?php echo e(ucfirst($service['status'] ?? 'published')); ?></span>
                                <?php if (!empty($service['created_at'])): ?><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo e(date_label($service['created_at'] ?? '')); ?></span><?php endif; ?>
                            </p>
                            <a class="uni-btn" href="service-details.php?id=<?php echo (int) $service['id']; ?>">
                                <?php echo e(t('services_view_details')); ?> &rarr;
                            </a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if ($home['services_demo']): ?>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('services_demo_note')); ?></p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
