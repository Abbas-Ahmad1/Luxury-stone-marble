<?php
/**
 * Admin layout — header + sidebar (Stage 4).
 * Requires admin/includes/auth.php (require_login, admin_username,
 * admin_counts) and sets $adminPageTitle / $activeNav before including.
 */
$counts = admin_counts();
$activeNav = $activeNav ?? 'dashboard';
$adminPageTitle = $adminPageTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo e($adminPageTitle); ?> — Admin | <?php echo e(admin_get_setting('business_name_en', 'Stone & Marble Specialist')); ?></title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../assets/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="../assets/favicon.svg">
    <link href="assets/css/admin.css" rel="stylesheet">
    <link href="assets/css/admin-forms.css" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation">
        <a class="admin-brand" href="dashboard.php">
            <span class="admin-brand-mark"><i class="fa-solid fa-gem" aria-hidden="true"></i></span>
            <span class="admin-brand-text">
                <span class="admin-brand-name">Stone &amp; Marble</span>
                <span class="admin-brand-sub">Admin Panel</span>
            </span>
        </a>
        <nav class="admin-nav">
            <?php
            $navItems = [
                ['dashboard.php', 'dashboard', 'fa-solid fa-gauge-high', 'Dashboard'],
                ['services.php', 'services', 'fa-solid fa-border-all', 'Services'],
                ['projects.php', 'projects', 'fa-solid fa-building', 'Projects'],
                ['gallery.php', 'gallery', 'fa-solid fa-images', 'Gallery'],
                ['testimonials.php', 'testimonials', 'fa-solid fa-star', 'Testimonials'],
                ['quotations.php', 'quotations', 'fa-solid fa-file-invoice', 'Quotations'],
                ['messages.php', 'messages', 'fa-solid fa-envelope', 'Messages'],
                ['hero.php', 'hero', 'fa-solid fa-image', 'Hero Section'],
                ['about.php', 'about', 'fa-solid fa-circle-info', 'About Page'],
                ['settings.php', 'settings', 'fa-solid fa-gear', 'Settings'],
            ];
            foreach ($navItems as [$href, $key, $icon, $label]) {
                $active = ($activeNav === $key) ? ' active' : '';
                $badge = '';
                if ($key === 'quotations' && $counts['new_quotations'] > 0) {
                    $badge = '<span class="admin-badge">' . (int) $counts['new_quotations'] . '</span>';
                }
                if ($key === 'messages' && $counts['unread_messages'] > 0) {
                    $badge = '<span class="admin-badge">' . (int) $counts['unread_messages'] . '</span>';
                }
                echo '<a class="admin-nav-link' . $active . '" href="' . e($href) . '">'
                    . '<i class="' . e($icon) . '" aria-hidden="true"></i> '
                    . '<span>' . e($label) . '</span>' . $badge . '</a>';
            }
            ?>
        </nav>
        <div class="admin-sidebar-foot">
            <a class="admin-nav-link" href="../index.php" target="_blank" rel="noopener noreferrer">
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                <span>View Website</span>
            </a>
            <a class="admin-nav-link" href="logout.php">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-outline-secondary admin-menu-btn" type="button"
                    id="adminMenuBtn" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <h1 class="admin-title"><?php echo e($adminPageTitle); ?></h1>
            <span class="admin-user ms-auto">
                <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
                <?php echo e(admin_username() ?? ''); ?>
            </span>
        </header>

        <main class="admin-content container-fluid">
            <?php foreach (admin_flash_read() as $flash): ?>
                <div class="alert alert-<?php echo e($flash['type'] === 'error' ? 'danger' : $flash['type']); ?> alert-dismissible fade show" role="alert">
                    <?php echo e($flash['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
