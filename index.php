<?php
/**
 * Luxury Stone & Marble Contractor — Homepage (Stage 2).
 *
 * Sections in the exact order of the brief:
 * 1 Navbar — 2 Hero — 3 Statistics — 4 Services — 5 About —
 * 6 Projects — 7 Gallery (EXACTLY 4 images) — 8 Reviews —
 * 9 Final CTA — 10 Footer.
 * Services / projects / gallery come from MySQL via
 * includes/home-data.php, with clearly-marked demo fallback data
 * when the database is unavailable or a table is empty.
 * Testimonials have no fallback — fake reviews are never invented.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$services = $home['services'];
$projects = $home['projects'];
$gallery = array_slice($home['gallery'], 0, 4); // homepage: exactly 4
$testimonials = $home['testimonials'];
$stats = $home['stats'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <!-- 2. HERO -->
    <section class="hero" id="home" style="background-image: linear-gradient(rgba(32,32,32,0.72), rgba(32,32,32,0.55)), url('<?php echo e(IMG_HERO); ?>');">
        <div class="hero-marble" aria-hidden="true">
            <span class="marble-block marble-block-1"></span>
            <span class="marble-block marble-block-2"></span>
            <span class="marble-block marble-block-3"></span>
        </div>
        <div class="container position-relative">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hero-badge"><?php echo e(t('hero_badge')); ?></span>
                    <h1 class="hero-title"><?php echo e(t('hero_title')); ?></h1>
                    <p class="hero-description"><?php echo e(t('hero_description')); ?></p>
                    <div class="hero-actions">
                        <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#quote-modal">
                            <?php echo e(t('hero_cta_quote')); ?>
                        </button>
                        <a class="btn btn-outline-gold" href="index.php#projects">
                            <?php echo e(t('hero_cta_projects')); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. STATISTICS — placeholder figures (0) until the owner supplies real ones -->
    <section class="stats-section" id="stats">
        <div class="container">
            <h2 class="section-title text-center"><?php echo e(t('stats_title')); ?></h2>
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="stat-card reveal">
                        <span class="stat-number" data-count="<?php echo (int) $stats['services']; ?>">0</span>
                        <span class="stat-label"><?php echo e(t('stats_services')); ?></span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card reveal">
                        <span class="stat-number" data-count="<?php echo (int) $stats['projects']; ?>">0</span>
                        <span class="stat-label"><?php echo e(t('stats_projects')); ?></span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card reveal">
                        <span class="stat-number" data-count="<?php echo (int) $stats['experience']; ?>">0</span>
                        <span class="stat-label"><?php echo e(t('stats_experience')); ?></span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card reveal">
                        <span class="stat-number" data-count="<?php echo (int) $stats['support']; ?>">0</span>
                        <span class="stat-label"><?php echo e(t('stats_support')); ?></span>
                    </div>
                </div>
            </div>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('stats_note')); ?></p>
        </div>
    </section>

    <!-- 4. SERVICES -->
    <section class="section" id="services">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('services_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('services_subtitle')); ?></p>
            </div>
            <div class="row g-3 service-grid">
                <?php foreach ($services as $service): ?>
                <div class="col-6 col-md-4 col-lg-3 col-xl-2-4">
                    <article class="service-card service-card-compact reveal h-100">
                        <div class="service-image">
                            <img src="<?php echo e($service['image'] ?? ''); ?>" alt="<?php echo e(loc_title($service)); ?>" loading="lazy">
                            <span class="service-icon"><i class="<?php echo e($service['icon'] ?? service_icon((int) $service['id'])); ?>" aria-hidden="true"></i></span>
                            <?php if (!empty($service['demo'])): ?>
                            <span class="demo-badge"><?php echo e(t('demo_badge')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="service-body">
                            <h3><?php echo e(loc_title($service)); ?></h3>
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

    <!-- 5. ABOUT -->
    <section class="section section-beige" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image reveal">
                        <img src="<?php echo e(IMG_ABOUT); ?>" alt="<?php echo e(t('about_title')); ?>" loading="lazy" class="img-fluid">
                        <span class="about-frame" aria-hidden="true"></span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title"><?php echo e(t('about_title')); ?></h2>
                    <p><?php echo e(t('about_text')); ?></p>
                    <ul class="about-points">
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('about_point_quality')); ?></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('about_point_craft')); ?></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo e(t('about_point_satisfaction')); ?></li>
                    </ul>
                    <p class="text-muted small"><?php echo e(t('about_note')); ?></p>
                    <a class="btn btn-gold" href="index.php#services"><?php echo e(t('about_cta')); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PROJECTS -->
    <section class="section" id="projects">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('projects_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('projects_subtitle')); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach (array_slice($projects, 0, 4) as $project): ?>
                <div class="col-md-6 col-lg-3">
                    <article class="project-card reveal h-100">
                        <div class="project-image">
                            <img src="<?php echo e($project['image'] ?? ''); ?>" alt="<?php echo e(loc_title($project)); ?>" loading="lazy">
                            <?php if (!empty($project['demo'])): ?>
                            <span class="demo-badge"><?php echo e(t('demo_badge')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="project-body">
                            <h3><?php echo e(loc_title($project)); ?></h3>
                            <p class="mb-1"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo e($project['location'] ?? ''); ?></p>
                            <p class="text-muted small mb-2"><?php echo e($project['category'] ?? ''); ?></p>
                            <a class="btn btn-outline-dark btn-sm" href="project-details.php?id=<?php echo (int) $project['id']; ?>"><?php echo e(t('common_view_details')); ?></a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if ($home['projects_demo']): ?>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('projects_demo_note')); ?></p>
            <?php endif; ?>
            <div class="text-center mt-4">
                <a class="btn btn-gold" href="projects.php"><?php echo e(t('projects_view_all')); ?></a>
            </div>
        </div>
    </section>

    <!-- 7. GALLERY — exactly four images on the homepage -->
    <section class="section section-beige" id="gallery">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('gallery_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('gallery_subtitle')); ?></p>
            </div>
            <div class="row g-3">
                <?php foreach ($gallery as $index => $image): ?>
                <div class="col-6 col-md-3">
                    <figure class="gallery-item reveal">
                        <a href="<?php echo e($image['image']); ?>" target="_blank" rel="noopener noreferrer" data-lightbox data-index="<?php echo (int) $index; ?>"
                           data-src="<?php echo e($image['image']); ?>"
                           data-caption="<?php echo e(loc_caption($image)); ?>">
                            <img src="<?php echo e($image['image']); ?>" alt="<?php echo e(loc_caption($image)); ?>" loading="lazy">
                        </a>
                        <figcaption><?php echo e(loc_caption($image)); ?></figcaption>
                    </figure>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if ($home['gallery_demo']): ?>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('gallery_demo_note')); ?></p>
            <?php endif; ?>
            <div class="text-center mt-4">
                <a class="btn btn-gold" href="gallery.php"><?php echo e(t('gallery_view_all')); ?></a>
            </div>
        </div>
    </section>

    <!-- 8. REVIEWS — only real testimonials from the database, never invented -->
    <section class="section" id="reviews">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('reviews_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('reviews_subtitle')); ?></p>
            </div>
            <?php if (!empty($testimonials)): ?>
            <div class="testimonial-slider" id="testimonial-slider" data-autoplay="20000" tabindex="0"
                 aria-roledescription="carousel" aria-label="<?php echo e(t('reviews_title')); ?>">
                <div class="testimonial-viewport">
                    <?php foreach ($testimonials as $tIndex => $review): ?>
                    <article class="review-card testimonial-slide<?php echo $tIndex === 0 ? ' is-active' : ''; ?>"<?php echo $tIndex === 0 ? '' : ' hidden'; ?> aria-hidden="<?php echo $tIndex === 0 ? 'false' : 'true'; ?>">
                        <?php $tImg = $review['image'] ?? ''; ?>
                        <?php if ($tImg !== ''): ?>
                        <img class="review-avatar" src="<?php echo e($tImg); ?>" alt="<?php echo e($review['customer_name'] ?? ''); ?>" loading="lazy">
                        <?php else: ?>
                        <span class="review-avatar review-avatar-fallback" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                        <?php endif; ?>
                        <p class="review-stars" aria-label="<?php echo (int) ($review['rating'] ?? 5); ?> / 5">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-solid fa-star<?php echo ($i <= (int) ($review['rating'] ?? 5)) ? '' : ' text-muted'; ?>" aria-hidden="true"></i>
                            <?php endfor; ?>
                        </p>
                        <p class="review-text"><?php echo e(($lang === 'ar') ? ($review['review_ar'] ?? '') : ($review['review_en'] ?? '')); ?></p>
                        <p class="review-name mb-0"><?php echo e($review['customer_name'] ?? ''); ?></p>
                        <?php if (!empty($review['location'] ?? '')): ?>
                        <p class="review-location text-muted small mb-0"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo e($review['location']); ?></p>
                        <?php endif; ?>
                    </article>
                    <?php endforeach; ?>
                </div>
                <div class="testimonial-controls">
                    <button type="button" class="testimonial-nav" id="testimonial-prev" aria-label="<?php echo e(t('reviews_prev')); ?>"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                    <div class="testimonial-dots" role="tablist" aria-label="<?php echo e(t('reviews_title')); ?>">
                        <?php foreach ($testimonials as $tIndex => $review): ?>
                        <button type="button" class="testimonial-dot<?php echo $tIndex === 0 ? ' is-active' : ''; ?>" data-slide="<?php echo (int) $tIndex; ?>" role="tab" aria-label="<?php echo (int) $tIndex + 1; ?>" aria-selected="<?php echo $tIndex === 0 ? 'true' : 'false'; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="testimonial-nav" id="testimonial-next" aria-label="<?php echo e(t('reviews_next')); ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                </div>
                <p class="text-center text-muted small mt-2 mb-0"><?php echo e(t('reviews_autoplay_note')); ?></p>
            </div>
            <?php else: ?>
            <div class="empty-state text-center">
                <i class="fa-regular fa-comments" aria-hidden="true"></i>
                <p class="mb-0"><?php echo e(t('reviews_empty')); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 9. FINAL CTA -->
    <section class="final-cta" id="quote">
        <div class="container text-center">
            <h2 class="reveal"><?php echo e(t('cta_title')); ?></h2>
            <p class="reveal"><?php echo e(t('cta_text')); ?></p>
            <button type="button" class="btn btn-gold btn-lg reveal" data-bs-toggle="modal" data-bs-target="#quote-modal">
                <?php echo e(t('cta_button')); ?>
            </button>
        </div>
    </section>
</main>

<?php
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/gallery-lightbox.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
