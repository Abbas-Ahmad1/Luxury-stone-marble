<?php
/**
 * Project detail page (Stage 3, new).
 * Photo, title, location, category, completion date, description,
 * related gallery images, related projects, quote button, 404 state.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

// Strict ID validation: only a positive whole number is accepted
// (?id=abc, ?id=1abc, ?id=-5, ?id[]=1 all become the custom 404).
$rawId = $_GET['id'] ?? '';
$id = (is_string($rawId) && ctype_digit($rawId)) ? (int) $rawId : 0;
$project = ($id > 0) ? find_project($id) : null;
$home = get_home_data();

if ($project !== null) {
    $pageTitle = loc_title($project) . ' | ' . t('site_name');
    $pageDescription = mb_substr(loc_desc($project), 0, 160, 'UTF-8');
    $related = array_values(array_filter(
        $home['projects'],
        static fn(array $p): bool => (int) $p['id'] !== (int) $project['id']
            && (($p['category'] ?? '') === ($project['category'] ?? ''))
    ));
    if (empty($related)) {
        $related = array_values(array_filter(
            $home['projects'],
            static fn(array $p): bool => (int) $p['id'] !== (int) $project['id']
        ));
    }
    $related = array_slice($related, 0, 3);
    $relatedGallery = !empty($project['category'])
        ? gallery_for_category((string) $project['category'], 4)
        : [];
}

if ($project === null) {
    // Missing project: real HTTP 404 + custom 404 page (Phase 13).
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
                    <li class="breadcrumb-item"><a href="projects.php"><?php echo e(t('projects_title')); ?></a></li>
                    <?php if ($project !== null): ?>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e(loc_title($project)); ?></li>
                    <?php endif; ?>
                </ol>
            </nav>

            <?php if ($project === null): ?>
                <div class="empty-state text-center">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <p class="mb-3"><?php echo e(t('project_not_found')); ?></p>
                    <a class="btn btn-gold" href="projects.php"><?php echo e(t('back_to_projects')); ?></a>
                </div>
            <?php else: ?>
                <div class="row g-5">
                    <div class="col-lg-6">
                        <img src="<?php echo e(image_url($project['image'] ?? '')); ?>" alt="<?php echo e(loc_title($project)); ?>" class="img-fluid rounded w-100 detail-image" onerror="this.onerror=null;this.src='assets/img/placeholder-project-1.svg';">
                        <?php if (!empty($project['demo'])): ?>
                        <p class="text-muted small mt-2 mb-0"><?php echo e(t('projects_demo_note')); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6">
                        <?php if (!empty($project['demo'])): ?>
                        <span class="demo-badge demo-badge-inline"><?php echo e(t('demo_badge')); ?></span>
                        <?php endif; ?>
                        <h1 class="section-title"><?php echo e(loc_title($project)); ?></h1>
                        <dl class="project-meta">
                            <div><dt><?php echo e(t('project_location')); ?></dt><dd><?php echo e($project['location'] ?? '—'); ?></dd></div>
                            <div><dt><?php echo e(t('project_category')); ?></dt><dd><?php echo e($project['category'] ?? '—'); ?></dd></div>
                            <?php if (!empty($project['completion_date'])): ?>
                            <div><dt><?php echo e(t('project_completed')); ?></dt><dd><?php echo e($project['completion_date']); ?></dd></div>
                            <?php endif; ?>
                        </dl>
                        <h2 class="h5 mt-3"><?php echo e(t('project_description')); ?></h2>
                        <p><?php echo e(loc_desc($project)); ?></p>
                        <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#quote-modal">
                            <?php echo e(t('hero_cta_quote')); ?>
                        </button>
                        <a class="btn btn-outline-dark" href="projects.php"><?php echo e(t('back_to_projects')); ?></a>
                    </div>
                </div>

                <?php if (!empty($relatedGallery)): ?>
                <h2 class="section-title mt-5"><?php echo e(t('project_gallery')); ?></h2>
                <div class="row g-3">
                    <?php foreach ($relatedGallery as $index => $image): ?>
                    <div class="col-6 col-md-3">
                        <figure class="gallery-item">
                            <a href="<?php echo e(image_url($image['image'] ?? '', 'assets/img/placeholder-gallery-facade.svg')); ?>" target="_blank" rel="noopener noreferrer" data-lightbox data-index="<?php echo (int) $index; ?>"
                               data-src="<?php echo e(image_url($image['image'] ?? '', 'assets/img/placeholder-gallery-facade.svg')); ?>"
                               data-caption="<?php echo e(loc_caption($image)); ?>">
                                <img src="<?php echo e(image_url($image['image'] ?? '', 'assets/img/placeholder-gallery-facade.svg')); ?>" alt="<?php echo e(loc_caption($image)); ?>" loading="lazy">
                            </a>
                            <figcaption><?php echo e(loc_caption($image)); ?></figcaption>
                        </figure>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($related)): ?>
                <h2 class="section-title mt-5"><?php echo e(t('project_related')); ?></h2>
                <div class="row g-4">
                    <?php foreach ($related as $rel): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="uni-card project-card h-100">
                            <div class="uni-media">
                                <a href="project-details.php?id=<?php echo (int) $rel['id']; ?>">
                                    <img src="<?php echo e(image_url($rel['image'] ?? '')); ?>" alt="<?php echo e(loc_title($rel)); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder-project-1.svg';">
                                </a>
                                <?php if (!empty($rel['category'])): ?>
                                <span class="uni-badge"><?php echo e($rel['category']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="uni-body">
                                <h3 class="uni-title"><a href="project-details.php?id=<?php echo (int) $rel['id']; ?>"><?php echo e(loc_title($rel)); ?></a></h3>
                                <p class="uni-desc"><?php echo e(excerpt_words(loc_desc($rel), 80)); ?></p>
                                <p class="uni-meta">
                                    <?php if (!empty($rel['location'])): ?><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo e($rel['location']); ?></span><?php endif; ?>
                                </p>
                                <a class="uni-btn" href="project-details.php?id=<?php echo (int) $rel['id']; ?>"><?php echo e(t('common_view_detail')); ?> &rarr;</a>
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
require __DIR__ . '/includes/gallery-lightbox.php';
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
