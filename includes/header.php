<?php
// Shared page head. Requires includes/language.php and includes/functions.php
// to be loaded first ($lang, $dir and t() must exist).
// Pages may set $pageTitle / $pageDescription before including this file
// for SEO-friendly per-page titles; otherwise the site defaults are used.
$seoTitleKey = ($lang === 'ar') ? 'seo_title_ar' : 'seo_title_en';
$seoDescKey = ($lang === 'ar') ? 'seo_description_ar' : 'seo_description_en';
$pageTitle = $pageTitle ?? site_setting($seoTitleKey, t('site_name') . ' | ' . t('site_tagline'));
$pageDescription = $pageDescription ?? site_setting($seoDescKey, t('site_tagline'));
?><!DOCTYPE html>
<html lang="<?php echo e($lang); ?>" dir="<?php echo e($dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e($pageDescription); ?>">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDescription); ?>">
    <meta property="og:type" content="website">
    <title><?php echo e($pageTitle); ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Arabic + Latin typography -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Brand favicon (same on every page) -->
    <link rel="icon" href="assets/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="192x192" href="assets/favicon-192x192.png">
    <!-- Site styles -->
    <link href="assets/css/style.css" rel="stylesheet">
    <script>document.documentElement.classList.add('js');</script>
    <!-- GSAP (animations are optional — main.js guards against its absence) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
</head>
<body>
