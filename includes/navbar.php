<?php
// Premium sticky navbar with dropdown menus.
// The homepage is hero + projects + gallery only, so About and
// Services always link to their separate pages. On index.php,
// Projects/Gallery link to the homepage sections (#projects/#gallery);
// on every other page they link to projects.php / gallery.php.
// $currentPage is set by pages before including the navbar; default home.
//
// Dropdowns (Bootstrap 5, tap-to-open — never hover-only):
// - Services: all published services from MySQL, to service-details.php
// - Projects: All Projects + published categories from MySQL
// Dropdown data is loaded here lazily so pages that do not include
// home-data.php still get working menus.
$otherLang = ($lang === 'ar') ? 'en' : 'ar';
$currentPage = $currentPage ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$isHome = ($currentPage === 'index.php');
$sectionAnchor = static function (string $section) use ($isHome): string {
    return $isHome ? '#' . $section : $section . '.php';
};
$navActive = static function (string $page) use ($currentPage, $isHome): string {
    return ($currentPage === $page) ? ' active' : '';
};
$navServices = [];
$navCategories = [];
if (!function_exists('get_home_data')) {
    require_once __DIR__ . '/home-data.php';
}
if (function_exists('get_home_data')) {
    try {
        $navHome = get_home_data();
        $navServices = $navHome['services'] ?? [];
    } catch (Throwable $e) {
        $navServices = [];
    }
    if (function_exists('project_categories')) {
        try {
            $navCategories = project_categories();
        } catch (Throwable $e) {
            $navCategories = [];
        }
    }
}
$navServicesActive = in_array($currentPage, ['services.php', 'service-details.php'], true) ? ' active' : '';
$navProjectsActive = in_array($currentPage, ['projects.php', 'project-details.php'], true) ? ' active' : '';
?>
<header class="site-navbar sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark" aria-label="<?php echo e(t('menu')); ?>">
        <div class="container">
            <a class="navbar-brand brand" href="index.php">
                <?php $siteLogo = site_setting('logo', ''); ?>
                <?php if ($siteLogo !== ''): ?>
                    <img src="<?php echo e($siteLogo); ?>" alt="<?php echo e(t('site_name')); ?>" style="height:44px;width:auto;border-radius:8px;">
                <?php else: ?>
                    <span class="brand-mark"><i class="fa-solid fa-gem" aria-hidden="true"></i></span>
                <?php endif; ?>
                <span class="brand-text">
                    <span class="brand-name"><?php echo e(t('site_name')); ?></span>
                    <span class="brand-tagline"><?php echo e(t('site_tagline')); ?></span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="<?php echo e(t('menu')); ?>">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link<?php echo $navActive('index.php'); ?>" href="index.php"><?php echo e(t('nav_home')); ?></a></li>
                    <li class="nav-item"><a class="nav-link<?php echo $navActive('about.php'); ?>" href="about.php"><?php echo e(t('nav_about')); ?></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle<?php echo $navServicesActive; ?>" href="services.php"
                           id="navServicesDropdown" role="button" data-bs-toggle="dropdown"
                           aria-expanded="false" aria-haspopup="true"><?php echo e(t('nav_services')); ?></a>
                        <ul class="dropdown-menu" aria-labelledby="navServicesDropdown">
                            <?php foreach ($navServices as $navService): ?>
                            <li><a class="dropdown-item" href="service-details.php?id=<?php echo (int) $navService['id']; ?>"><?php echo e(loc_title($navService)); ?></a></li>
                            <?php endforeach; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="services.php"><?php echo e(t('nav_all_services')); ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle<?php echo $navProjectsActive; ?>" href="<?php echo e($sectionAnchor('projects')); ?>"
                           id="navProjectsDropdown" role="button" data-bs-toggle="dropdown"
                           aria-expanded="false" aria-haspopup="true"><?php echo e(t('nav_projects')); ?></a>
                        <ul class="dropdown-menu" aria-labelledby="navProjectsDropdown">
                            <li><a class="dropdown-item" href="projects.php"><?php echo e(t('nav_all_projects')); ?></a></li>
                            <?php foreach ($navCategories as $navCat): ?>
                            <li><a class="dropdown-item" href="projects.php?category=<?php echo e($navCat); ?>"><?php echo e($navCat); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link<?php echo $navActive('gallery.php'); ?>" href="<?php echo e($sectionAnchor('gallery')); ?>"><?php echo e(t('nav_gallery')); ?></a></li>
                    <li class="nav-item"><a class="nav-link nav-admin-link" href="admin/login.php"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> <?php echo e(t('nav_admin')); ?></a></li>
                </ul>
                <a class="btn btn-gold lang-switch" href="<?php echo e(url_with_lang($otherLang)); ?>">
                    <i class="fa-solid fa-globe" aria-hidden="true"></i> <?php echo e(t('lang_switch')); ?>
                </a>
            </div>
        </div>
    </nav>
</header>
