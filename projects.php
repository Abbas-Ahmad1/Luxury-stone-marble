<?php
/**
 * All projects page (Stage 3, full).
 * Category filter (?category=) + pagination (12 per page, 3 rows of 4).
 * Cards link to project-details.php. Demo fallback when DB is empty.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$categories = project_categories();
$category = $_GET['category'] ?? 'all';
if ($category !== 'all' && !in_array($category, $categories, true)) {
    $category = 'all';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$result = get_projects_page($category, $page, 12);
$projects = $result['items'];
$pages = $result['pages'];
$page = $result['page'];
$pageTitle = t('projects_title') . ' | ' . t('site_name');

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <div class="section-head text-center">
                <h1 class="section-title"><?php echo e(t('projects_title')); ?></h1>
                <p class="section-subtitle"><?php echo e(t('projects_subtitle')); ?></p>
            </div>

            <div class="text-center mb-4" role="group" aria-label="<?php echo e(t('projects_title')); ?>">
                <a class="btn <?php echo ($category === 'all') ? 'btn-gold' : 'btn-outline-dark'; ?> btn-sm m-1"
                   href="projects.php?category=all"><?php echo e(t('projects_filter_all')); ?></a>
                <?php foreach ($categories as $cat): ?>
                <a class="btn <?php echo ($cat === $category) ? 'btn-gold' : 'btn-outline-dark'; ?> btn-sm m-1"
                   href="projects.php?category=<?php echo e($cat); ?>"><?php echo e($cat); ?></a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($projects)): ?>
            <div class="empty-state text-center">
                <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
                <p class="mb-0"><?php echo e(t('projects_empty')); ?></p>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($projects as $project): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <article class="uni-card project-card reveal h-100">
                        <div class="uni-media">
                            <a href="project-details.php?id=<?php echo (int) $project['id']; ?>">
                                <img src="<?php echo e(image_url($project['image'] ?? '')); ?>" alt="<?php echo e(loc_title($project)); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder-project-1.svg';">
                            </a>
                            <?php if (!empty($project['category'])): ?>
                            <span class="uni-badge"><?php echo e($project['category']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($project['demo'])): ?>
                            <span class="demo-badge"><?php echo e(t('demo_badge')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="uni-body">
                            <h3 class="uni-title"><a href="project-details.php?id=<?php echo (int) $project['id']; ?>"><?php echo e(loc_title($project)); ?></a></h3>
                            <p class="uni-desc"><?php echo e(excerpt_words(loc_desc($project), 80)); ?></p>
                            <p class="uni-meta">
                                <?php if (!empty($project['location'])): ?><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo e($project['location']); ?></span><?php endif; ?>
                                <?php if (!empty($project['completion_date'])): ?><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo e(date_label($project['completion_date'] ?? '')); ?></span><?php elseif (!empty($project['created_at'])): ?><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo e(date_label($project['created_at'] ?? '')); ?></span><?php endif; ?>
                            </p>
                            <a class="uni-btn" href="project-details.php?id=<?php echo (int) $project['id']; ?>"><?php echo e(t('common_view_project')); ?> &rarr;</a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($pages > 1): ?>
            <nav aria-label="<?php echo e(t('projects_title')); ?>" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="projects.php?category=<?php echo e($category); ?>&amp;page=<?php echo $page - 1; ?>">&laquo; <?php echo e(t('pagination_prev')); ?></a></li>
                    <?php endif; ?>
                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                    <li class="page-item <?php echo ($p === $page) ? 'active' : ''; ?>"><a class="page-link" href="projects.php?category=<?php echo e($category); ?>&amp;page=<?php echo $p; ?>"><?php echo $p; ?></a></li>
                    <?php endfor; ?>
                    <?php if ($page < $pages): ?>
                    <li class="page-item"><a class="page-link" href="projects.php?category=<?php echo e($category); ?>&amp;page=<?php echo $page + 1; ?>"><?php echo e(t('pagination_next')); ?> &raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

            <?php if ($home['projects_demo']): ?>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('projects_demo_note')); ?></p>
            <?php endif; ?>
            <div class="text-center mt-4">
                <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#quote-modal">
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
