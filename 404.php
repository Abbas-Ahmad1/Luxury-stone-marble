<?php
/**
 * Custom 404 error page (Project Update Phase 13).
 *
 * Sends the correct HTTP 404 status code and never redirects to the
 * homepage. Apache maps missing URLs here via .htaccess ErrorDocument.
 * No server paths or PHP error details are exposed.
 */

declare(strict_types=1);

http_response_code(404);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = t('notfound_title') . ' | ' . t('site_name');
$pageDescription = t('notfound_heading');

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
require __DIR__ . '/includes/notfound-content.php';
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
