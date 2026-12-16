<?php
/**
 * Luxury Stone & Marble Contractor — Homepage (simplified, Dec 2026).
 *
 * Homepage (client update): Navbar — Hero — Services cards (4) —
 * Projects cards (4) — Gallery cards (4) — Footer. Each card: image on
 * top, description below, "View Detail" button.
 *
 * Removed from the homepage: statistics, about, testimonials
 * slider and the inline quotation section. Those live on their own
 * separate pages now: about.php, services.php, projects.php, gallery.php.
 * Testimonials are still managed in the admin panel, but no testimonial
 * is shown on the homepage.
 *
 * Projects / gallery come from MySQL via includes/home-data.php, with
 * clearly-marked demo fallback data when the database is unavailable
 * or a table is empty.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$home = get_home_data();
$projects = $home['projects'];
$gallery = array_slice($home['gallery'], 0, 4); // homepage: exactly 4
$services = array_slice($home['services'], 0, 4); // homepage services cards: 4
$hero = hero_data(); // DB-driven hero image + title + description

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main>
    <!-- 2. HERO -->
    <section class="hero" id="home" style="background-image: linear-gradient(rgba(32,32,32,0.72), rgba(32,32,32,0.55)), url('<?php echo e(image_url($hero['image'] ?? '', 'assets/img/placeholder-hero.svg')); ?>');">
        <div class="hero-marble" aria-hidden="true">
            <span class="marble-block marble-block-1"></span>
            <span class="marble-block marble-block-2"></span>
            <span class="marble-block marble-block-3"></span>
        </div>
        <div class="container position-relative">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hero-badge"><?php echo e(t('hero_badge')); ?></span>
                    <h1 class="hero-title"><?php echo e($hero['title']); ?></h1>
                    <p class="hero-description"><?php echo e($hero['description']); ?></p>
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

    <!-- 3. SERVICES — 4 cards: image top, description, View Detail -->
    <section class="section" id="services">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('services_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('services_subtitle')); ?></p>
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
                            <h3 class="uni-title"><?php echo e(loc_title($service)); ?></h3>
                            <p class="uni-desc"><?php echo e(loc_desc($service)); ?></p>
                            <a class="uni-btn" href="service-details.php?id=<?php echo (int) $service['id']; ?>"><?php echo e(t('common_view_detail')); ?> &rarr;</a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if ($home['services_demo']): ?>
            <p class="text-center text-muted small mt-3 mb-0"><?php echo e(t('services_demo_note')); ?></p>
            <?php endif; ?>
            <div class="text-center mt-4">
                <a class="btn btn-gold" href="services.php"><?php echo e(t('common_view_all')); ?></a>
            </div>
        </div>
    </section>

    <!-- 4. PROJECTS — 4 pictures, full list on projects.php -->
    <section class="section section-beige" id="projects">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('projects_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('projects_subtitle')); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach (array_slice($projects, 0, 4) as $project): ?>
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
                            <h3 class="uni-title"><?php echo e(loc_title($project)); ?></h3>
                            <p class="uni-desc"><?php echo e(excerpt_words(loc_desc($project), 80)); ?></p>
                            <p class="uni-meta">
                                <?php if (!empty($project['location'])): ?><span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo e($project['location']); ?></span><?php endif; ?>
                                <?php if (!empty($project['completion_date'])): ?><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo e(date_label($project['completion_date'] ?? '')); ?></span><?php endif; ?>
                            </p>
                            <a class="uni-btn" href="project-details.php?id=<?php echo (int) $project['id']; ?>"><?php echo e(t('common_view_detail')); ?> &rarr;</a>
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

    <!-- 5. GALLERY — exactly four images on the homepage -->
    <section class="section" id="gallery">
        <div class="container">
            <div class="section-head text-center">
                <h2 class="section-title"><?php echo e(t('gallery_title')); ?></h2>
                <p class="section-subtitle"><?php echo e(t('gallery_subtitle')); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach ($gallery as $index => $image): ?>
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
                                <?php if (!empty($image['created_at'])): ?><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo e(date_label($image['created_at'] ?? '')); ?></span><?php endif; ?>
                            </p>
                            <a class="uni-btn" href="gallery.php"><?php echo e(t('common_view_detail')); ?> &rarr;</a>
                        </div>
                    </article>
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
</main>

<?php
require __DIR__ . '/includes/quote-modal.php';
require __DIR__ . '/includes/gallery-lightbox.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
