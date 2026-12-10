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
                <div class="col-md-6 col-lg-4">
                    <article class="service-card reveal h-100">
                        <div class="service-image">
                            <img src="<?php echo e($service['image'] ?? ''); ?>" alt="<?php echo e(loc_title($service)); ?>" loading="lazy">
                            <span class="service-icon"><i class="<?php echo e($service['icon'] ?? service_icon((int) $service['id'])); ?>" aria-hidden="true"></i></span>
                            <?php if (!empty($service['demo'])): ?>
                            <span class="demo-badge"><?php echo e(t('demo_badge')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="service-body">
                            <h2 class="h5"><?php echo e(loc_title($service)); ?></h2>
                            <p><?php echo e(loc_desc($service)); ?></p>
                            <a class="btn btn-gold btn-sm" href="service-details.php?id=<?php echo (int) $service['id']; ?>">
                                <?php echo e(t('services_view_details')); ?>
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
