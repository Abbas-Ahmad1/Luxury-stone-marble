<?php
/**
 * Full gallery page (Stage 3, full).
 * Images from MySQL (demo fallback), category filtering
 * (?category=all|facade|flooring|staircase|installation),
 * lightbox, responsive grid, lazy loading, AR/EN captions,
 * pagination (12 per page) when needed, empty state.
 * NOTE: the homepage (index.php) still shows exactly 4 images —
 * that count is not changed by this page.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$categories = ['all', 'facade', 'flooring', 'staircase', 'installation'];
$category = $_GET['category'] ?? 'all';
if (!in_array($category, $categories, true)) {
    $category = 'all';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$result = get_gallery_page($category, $page, 12);
$images = $result['items'];
$pages = $result['pages'];
$page = $result['page'];
$pageTitle = t('gallery_title') . ' | ' . t('site_name');

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <div class="section-head text-center">
                <h1 class="section-title"><?php echo e(t('gallery_title')); ?></h1>
                <p class="section-subtitle"><?php echo e(t('gallery_subtitle')); ?></p>
            </div>
            <div class="text-center mb-4" role="group" aria-label="<?php echo e(t('gallery_title')); ?>">
                <?php foreach ($categories as $cat): ?>
                <a class="btn <?php echo ($cat === $category) ? 'btn-gold' : 'btn-outline-dark'; ?> btn-sm m-1"
                   href="gallery.php?category=<?php echo e($cat); ?>">
                    <?php echo ($cat === 'all') ? e(t('gallery_category_all')) : e(gallery_category_label($cat)); ?>
                </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($images)): ?>
            <div class="empty-state text-center">
                <i class="fa-regular fa-image" aria-hidden="true"></i>
                <p class="mb-0"><?php echo e(t('gallery_empty')); ?></p>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($images as $index => $image): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <article class="uni-card gallery-item reveal h-100">
                        <div class="uni-media">
                            <a href="<?php echo e(image_url($image['image'] ?? '', 'assets/img/placeholder-gallery-facade.svg')); ?>" target="_blank" rel="noopener noreferrer" data-lightbox data-index="<?php echo (int) $index; ?>"
                               data-src="<?php echo e(image_url($image['image'] ?? '', 'assets/img/placeholder-gallery-facade.svg')); ?>"
                               data-caption="<?php echo e(loc_caption($image)); ?>">
                                <img src="<?php echo e(image_url($image['image'] ?? '', 'assets/img/placeholder-gallery-facade.svg')); ?>" alt="<?php echo e(loc_caption($image)); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder-gallery-facade.svg';">
                            </a>
                            <?php if (!empty($image['category'])): ?>
                            <span class="uni-badge"><?php echo e(gallery_category_label($image['category'])); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="uni-body">
                            <h3 class="uni-title"><?php echo e(loc_caption($image)); ?></h3>
                            <p class="uni-desc"><?php echo e(loc_caption($image)); ?></p>
                            <p class="uni-meta">
                                <?php if (!empty($image['category'])): ?><span><?php echo e(gallery_category_label($image['category'])); ?></span><?php endif; ?>
                                <span><?php echo e(t('card_status')); ?>: <?php echo e(ucfirst($image['status'] ?? 'published')); ?></span>
                                <?php if (!empty($image['created_at'])): ?><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo e(date_label($image['created_at'] ?? '')); ?></span><?php endif; ?>
                            </p>
                            <button type="button" class="uni-btn" data-lightbox-btn="<?php echo (int) $index; ?>"><?php echo e(t('common_view_details')); ?> &rarr;</button>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($pages > 1): ?>
            <nav aria-label="<?php echo e(t('gallery_title')); ?>" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="gallery.php?category=<?php echo e($category); ?>&amp;page=<?php echo $page - 1; ?>">&laquo; <?php echo e(t('pagination_prev')); ?></a></li>
                    <?php endif; ?>
                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                    <li class="page-item <?php echo ($p === $page) ? 'active' : ''; ?>"><a class="page-link" href="gallery.php?category=<?php echo e($category); ?>&amp;page=<?php echo $p; ?>"><?php echo $p; ?></a></li>
                    <?php endfor; ?>
                    <?php if ($page < $pages): ?>
                    <li class="page-item"><a class="page-link" href="gallery.php?category=<?php echo e($category); ?>&amp;page=<?php echo $page + 1; ?>"><?php echo e(t('pagination_next')); ?> &raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

            <?php if ($home['gallery_demo']): ?>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('gallery_demo_note')); ?></p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
require __DIR__ . '/includes/gallery-lightbox.php';
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
