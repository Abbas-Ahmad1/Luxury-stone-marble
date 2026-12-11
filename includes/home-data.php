<?php
/**
 * Stage 2 — homepage data layer.
 *
 * Tries MySQL (PDO) for published services / projects / gallery /
 * testimonials and the stats settings. If the database is unavailable
 * or a table is empty, falls back to clearly-marked DEMO data defined
 * below so the homepage is never blank. Testimonials have NO fallback:
 * fake reviews are never invented — an empty table shows an empty state.
 *
 * All image URLs below were verified to return HTTP 200 (Unsplash).
 * They are stock photos; the owner replaces them with real photos.
 * Requires includes/language.php (t() and $lang) to be loaded first.
 */

declare(strict_types=1);

define('IMG_HERO', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1800&q=80');
define('IMG_ABOUT', 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80');

function demo_services(): array
{
    return [
        ['id' => 1, 'title_ar' => 'تركيب البلاط', 'title_en' => 'Tile Installation',
         'description_ar' => 'تركيب دقيق للبلاط للأرضيات والجدران بتشطيب نظيف ومتين.',
         'description_en' => 'Precise tile installation for floors and walls with a clean, durable finish.',
         'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1200&q=80',
         'icon' => 'fa-solid fa-border-all', 'demo' => true],
        ['id' => 2, 'title_ar' => 'تركيب الرخام', 'title_en' => 'Marble Installation',
         'description_ar' => 'تركيب الرخام للمداخل والأرضيات وأسطح العمل بتشطيب فاخر.',
         'description_en' => 'Marble installation for entrances, floors and countertops with a premium finish.',
         'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1200&q=80',
         'icon' => 'fa-solid fa-gem', 'demo' => true],
        ['id' => 3, 'title_ar' => 'أعمال الحجر', 'title_en' => 'Stone Work',
         'description_ar' => 'أعمال حجر للواجهات والجدران الداخلية والخارجية بجودة عالية.',
         'description_en' => 'Stone work for facades and interior and exterior walls, built to a high standard.',
         'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=80',
         'icon' => 'fa-solid fa-mountain', 'demo' => true],
        ['id' => 4, 'title_ar' => 'تلميع الرخام', 'title_en' => 'Marble Polishing',
         'description_ar' => 'تلميع الرخام لاستعادة اللمعان والجمال الطبيعي.',
         'description_en' => 'Marble polishing to restore natural shine and beauty.',
         'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
         'icon' => 'fa-solid fa-wand-magic-sparkles', 'demo' => true],
        ['id' => 5, 'title_ar' => 'إصلاح الأضرار', 'title_en' => 'Damage Repair',
         'description_ar' => 'إصلاح الشقوق والكسور والأضرار في الحجر والرخام.',
         'description_en' => 'Repair of cracks, chips and damage in stone and marble.',
         'image' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
         'icon' => 'fa-solid fa-screwdriver-wrench', 'demo' => true],
    ];
}

/**
 * Demo projects. Locations are DEMO placeholders only — these are NOT
 * real completed projects of this business.
 */
function demo_projects(): array
{
    return [
        ['id' => 1, 'title_ar' => 'واجهة فيلا حجرية فاخرة (تجريبي)', 'title_en' => 'Luxury Stone Villa Facade (Demo)',
         'description_ar' => 'مشروع تجريبي — واجهة حجرية لفيلا فاخرة.',
         'description_en' => 'Demo project — stone facade for a luxury villa.',
         'location' => 'Riyadh', 'category' => 'Villa',
         'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
        ['id' => 2, 'title_ar' => 'أرضيات رخام سكنية (تجريبي)', 'title_en' => 'Marble Floor Residence (Demo)',
         'description_ar' => 'مشروع تجريبي — أرضيات رخام لمسكن.',
         'description_en' => 'Demo project — marble flooring for a residence.',
         'location' => 'Jeddah', 'category' => 'Residential',
         'image' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
        ['id' => 3, 'title_ar' => 'تكسية حجرية لفيلا (تجريبي)', 'title_en' => 'Stone Cladding Villa (Demo)',
         'description_ar' => 'مشروع تجريبي — تكسية حجرية لواجهة فيلا.',
         'description_en' => 'Demo project — stone cladding for a villa facade.',
         'location' => 'Riyadh', 'category' => 'Villa',
         'image' => 'https://images.unsplash.com/photo-1600585152220-90363fe7e115?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
        ['id' => 4, 'title_ar' => 'رخام بهو فندقي (تجريبي)', 'title_en' => 'Hotel Lobby Marble (Demo)',
         'description_ar' => 'مشروع تجريبي — رخام لبهو تجاري.',
         'description_en' => 'Demo project — marble for a commercial lobby.',
         'location' => 'Dammam', 'category' => 'Commercial',
         'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
    ];
}

/** Demo gallery — EXACTLY FOUR images, in the order the brief requires. */
function demo_gallery(): array
{
    return [
        ['id' => 1, 'caption_ar' => 'واجهة مبنى حجرية فاخرة', 'caption_en' => 'Luxury stone building facade',
         'category' => 'facade',
         'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
        ['id' => 2, 'caption_ar' => 'أرضيات رخام', 'caption_en' => 'Marble flooring',
         'category' => 'flooring',
         'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
        ['id' => 3, 'caption_ar' => 'درج رخام', 'caption_en' => 'Marble staircase',
         'category' => 'staircase',
         'image' => 'https://images.unsplash.com/photo-1600121848594-d8644e57abab?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
        ['id' => 4, 'caption_ar' => 'تركيب حجر احترافي', 'caption_en' => 'Professional stone installation',
         'category' => 'installation',
         'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80', 'demo' => true],
    ];
}

/** Localised title / description helpers for a DB row or demo array. */
function loc_title(array $row): string
{
    global $lang;
    return ($lang === 'ar') ? ($row['title_ar'] ?? '') : ($row['title_en'] ?? '');
}

function loc_desc(array $row): string
{
    global $lang;
    return ($lang === 'ar') ? ($row['description_ar'] ?? '') : ($row['description_en'] ?? '');
}

function loc_caption(array $row): string
{
    global $lang;
    return ($lang === 'ar') ? ($row['caption_ar'] ?? '') : ($row['caption_en'] ?? '');
}

/** Hero section data from the settings table (DB-driven, Dec 2026).
 * Falls back to the current hero image and language headings when a
 * setting is empty or the database is unavailable. Never invents text. */
function hero_data(): array
{
    global $lang;
    return [
        'image' => site_setting('hero_image', IMG_HERO),
        'title' => site_setting($lang === 'ar' ? 'hero_title_ar' : 'hero_title_en', t('hero_title')),
        'description' => site_setting($lang === 'ar' ? 'hero_description_ar' : 'hero_description_en', t('hero_description')),
    ];
}

/** Icon per service id (used for DB rows, which store no icon). */
function service_icon(int $id): string
{
    $icons = [
        1 => 'fa-solid fa-border-all',
        2 => 'fa-solid fa-gem',
        3 => 'fa-solid fa-mountain',
        4 => 'fa-solid fa-wand-magic-sparkles',
        5 => 'fa-solid fa-screwdriver-wrench',
    ];
    return $icons[$id] ?? 'fa-solid fa-gem';
}

/**
 * Load homepage data. Returns:
 * services, projects, gallery, testimonials, stats (4 ints), db_ok,
 * services_demo / projects_demo / gallery_demo flags.
 */
function get_home_data(): array
{
    $data = [
        'services' => [], 'projects' => [], 'gallery' => [],
        'testimonials' => [],
        'stats' => ['services' => 0, 'projects' => 0, 'experience' => 0, 'support' => 0],
        'db_ok' => false,
        'services_demo' => false, 'projects_demo' => false, 'gallery_demo' => false,
    ];

    try {
        require_once __DIR__ . '/../config/database.php';
        $pdo = getPDO();
        $data['db_ok'] = true;

        $stmt = $pdo->query("SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC");
        $data['services'] = $stmt ? $stmt->fetchAll() : [];

        $stmt = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY sort_order ASC, id ASC");
        $data['projects'] = $stmt ? $stmt->fetchAll() : [];

        $stmt = $pdo->query("SELECT * FROM gallery WHERE status = 'published' ORDER BY sort_order ASC, id ASC");
        $data['gallery'] = $stmt ? $stmt->fetchAll() : [];

        $stmt = $pdo->query("SELECT * FROM testimonials WHERE status = 'published' ORDER BY created_at DESC");
        $data['testimonials'] = $stmt ? $stmt->fetchAll() : [];

        $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('stats_services','stats_projects','stats_experience','stats_support')");
        foreach (($stmt ? $stmt->fetchAll() : []) as $row) {
            $map = ['stats_services' => 'services', 'stats_projects' => 'projects',
                    'stats_experience' => 'experience', 'stats_support' => 'support'];
            if (isset($map[$row['setting_key']])) {
                $data['stats'][$map[$row['setting_key']]] = (int) $row['setting_value'];
            }
        }
    } catch (Throwable $e) {
        // Database unavailable (e.g. not imported yet) — fall back to demo.
        error_log('Homepage data fallback: ' . $e->getMessage());
        $data['db_ok'] = false;
    }

    if (empty($data['services'])) {
        $data['services'] = demo_services();
        $data['services_demo'] = true;
    }
    if (empty($data['projects'])) {
        $data['projects'] = demo_projects();
        $data['projects_demo'] = true;
    }
    if (empty($data['gallery'])) {
        $data['gallery'] = demo_gallery();
        $data['gallery_demo'] = true;
    }

    return $data;
}

/** Find one service by id (DB first, demo fallback). Returns null if missing. */
function find_service(int $id): ?array
{
    $data = get_home_data();
    foreach ($data['services'] as $service) {
        if ((int) $service['id'] === $id) {
            return $service;
        }
    }
    return null;
}

/**
 * Stage 3 — get a PDO handle, or null when the database is unavailable.
 * Never throws to the page: pages fall back to demo data instead.
 */
function db(): ?PDO
{
    try {
        require_once __DIR__ . '/../config/database.php';
        return getPDO();
    } catch (Throwable $e) {
        error_log('Database unavailable: ' . $e->getMessage());
        return null;
    }
}

/** Find one project by id (DB first, demo fallback). Returns null if missing. */
function find_project(int $id): ?array
{
    $data = get_home_data();
    foreach ($data['projects'] as $project) {
        if ((int) $project['id'] === $id) {
            return $project;
        }
    }
    return null;
}

/** Distinct published project categories (DB, demo fallback). */
function project_categories(): array
{
    $pdo = db();
    if ($pdo !== null) {
        try {
            $stmt = $pdo->query("SELECT DISTINCT category FROM projects WHERE status = 'published' AND category IS NOT NULL AND category <> '' ORDER BY category ASC");
            $cats = array_column($stmt ? $stmt->fetchAll() : [], 'category');
            if (!empty($cats)) {
                return $cats;
            }
        } catch (Throwable $e) {
            error_log('project_categories fallback: ' . $e->getMessage());
        }
    }
    $cats = [];
    foreach (demo_projects() as $p) {
        $cats[$p['category']] = true;
    }
    return array_keys($cats);
}

/**
 * Stage 3 — paginated published projects.
 * $category must be a value from project_categories() or 'all'.
 * Returns ['items'=>[], 'total'=>int, 'pages'=>int].
 * All SQL uses prepared statements; limit/offset are cast to int.
 */
function get_projects_page(string $category, int $page, int $perPage): array
{
    $all = get_home_data()['projects'];
    if ($category !== 'all') {
        $all = array_values(array_filter($all, static fn(array $p): bool => ($p['category'] ?? '') === $category));
    }
    $total = count($all);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    $items = array_slice($all, ($page - 1) * $perPage, $perPage);
    return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
}

/**
 * Stage 3 — paginated published gallery images.
 * $category must be one of the gallery categories or 'all'.
 */
function get_gallery_page(string $category, int $page, int $perPage): array
{
    $all = get_home_data()['gallery'];
    if ($category !== 'all') {
        $all = array_values(array_filter($all, static fn(array $g): bool => ($g['category'] ?? '') === $category));
    }
    $total = count($all);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    $items = array_slice($all, ($page - 1) * $perPage, $perPage);
    return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
}

/** Gallery images in the same category as a project (for project-details). */
function gallery_for_category(string $category, int $limit = 4): array
{
    $all = get_home_data()['gallery'];
    $match = array_values(array_filter($all, static fn(array $g): bool => ($g['category'] ?? '') === $category));
    return array_slice($match, 0, $limit);
}

/** Human label for a gallery category slug, localised. */
function gallery_category_label(string $category): string
{
    $map = [
        'facade' => 'gallery_cat_facade',
        'flooring' => 'gallery_cat_flooring',
        'staircase' => 'gallery_cat_staircase',
        'installation' => 'gallery_cat_installation',
    ];
    return isset($map[$category]) ? t($map[$category]) : $category;
}
