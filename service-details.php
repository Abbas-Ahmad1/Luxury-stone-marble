<?php
/**
 * Service detail page (Stage 3, full).
 * Loads one service from MySQL (demo fallback), with SEO title/meta,
 * breadcrumb, description, benefits, related projects and a Request a
 * Quote button that opens the modal with this service pre-selected.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

// Strict ID validation: only a positive whole number is accepted
// (?id=abc, ?id=1abc, ?id=-5, ?id[]=1 all become the custom 404).
$rawId = $_GET['id'] ?? '';
$id = (is_string($rawId) && ctype_digit($rawId)) ? (int) $rawId : 0;
$service = ($id > 0) ? find_service($id) : null;
$home = get_home_data();
$related = array_slice($home['projects'], 0, 3);

if ($service !== null) {
    $pageTitle = loc_title($service) . ' | ' . t('site_name');
    $pageDescription = mb_substr(loc_desc($service), 0, 160, 'UTF-8');
    $quoteServiceId = (int) $service['id'];
}

if ($service === null) {
    // Missing service: real HTTP 404 + custom 404 page (Phase 13).
    http_response_code(404);
    $pageTitle = t('notfound_title') . ' | ' . t('site_name');
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/includes/navbar.php';
    require __DIR__ . '/includes/notfound-content.php';
    require __DIR__ . '/includes/whatsapp.php';
    require __DIR__ . '/includes/footer.php';
    exit;
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><?php echo e(t('breadcrumb_home')); ?></a></li>
                    <li class="breadcrumb-item"><a href="services.php"><?php echo e(t('services_title')); ?></a></li>
                    <?php if ($service !== null): ?>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e(loc_title($service)); ?></li>
                    <?php endif; ?>
                </ol>
            </nav>

            <?php if ($service === null): ?>
                <div class="empty-state text-center">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <p class="mb-3"><?php echo e(t('service_not_found')); ?></p>
                    <a class="btn btn-gold" href="services.php"><?php echo e(t('back_to_services')); ?></a>
                </div>
            <?php else: ?>
                <div class="row g-5">
                    <div class="col-lg-6">
                        <img src="<?php echo e(image_url($service['image'] ?? '', 'assets/img/placeholder-service-marble.svg')); ?>" alt="<?php echo e(loc_title($service)); ?>" class="img-fluid rounded w-100 detail-image" onerror="this.onerror=null;this.src='assets/img/placeholder-service-marble.svg';">
                        <?php if (!empty($service['demo'])): ?>
                        <p class="text-muted small mt-2 mb-0"><?php echo e(t('services_demo_note')); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6">
                        <?php if (!empty($service['demo'])): ?>
                        <span class="demo-badge demo-badge-inline"><?php echo e(t('demo_badge')); ?></span>
                        <?php endif; ?>
                        <h1 class="section-title"><?php echo e(loc_title($service)); ?></h1>
                        <h2 class="h5 mt-3"><?php echo e(t('service_description_title')); ?></h2>
                        <p><?php echo e(loc_desc($service)); ?></p>
                        <h2 class="h5 mt-4"><?php echo e(t('service_benefits_title')); ?></h2>
                        <ul class="about-points">
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('benefit_1')); ?></li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('benefit_2')); ?></li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('benefit_3')); ?></li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('benefit_4')); ?></li>
                        </ul>
                        <p class="text-muted small"><?php echo e(t('service_benefits_note')); ?></p>
                        <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#quote-modal" data-service-id="<?php echo (int) $service['id']; ?>">
                            <?php echo e(t('hero_cta_quote')); ?>
                        </button>
                        <a class="btn btn-outline-dark" href="services.php"><?php echo e(t('back_to_services')); ?></a>
                    </div>
                </div>

                <?php if (!empty($related)): ?>
                <h2 class="section-title mt-5"><?php echo e(t('service_related')); ?></h2>
                <div class="row g-4">
                    <?php foreach ($related as $project): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="uni-card project-card h-100">
                            <div class="uni-media">
                                <a href="project-details.php?id=<?php echo (int) $project['id']; ?>">
                                    <img src="<?php echo e(image_url($project['image'] ?? '')); ?>" alt="<?php echo e(loc_title($project)); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder-project-1.svg';">
                                </a>
                                <?php if (!empty($project['category'])): ?>
                                <span class="uni-badge"><?php echo e($project['category']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="uni-body">
                                <h3 class="uni-title"><a href="project-details.php?id=<?php echo (int) $project['id']; ?>"><?php echo e(loc_title($project)); ?></a></h3>
                                <p class="uni-desc"><?php echo e(excerpt_words(loc_desc($project), 80)); ?></p>
                                <p class="uni-meta">
                                    <?php if (!empty($project['location'])): ?><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo e($project['location']); ?></span><?php endif; ?>
                                </p>
                                <a class="uni-btn" href="project-details.php?id=<?php echo (int) $project['id']; ?>"><?php echo e(t('common_view_detail')); ?> &rarr;</a>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
