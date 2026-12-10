<?php
/**
 * Language handling.
 * Default: Arabic ('ar', RTL). English ('en', LTR) is the only alternative.
 * ?lang=ar|en switches language and preserves the current page.
 * Must be included before any output (it starts the session).
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$availableLanguages = ['ar', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $availableLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'ar';
if (!in_array($lang, $availableLanguages, true)) {
    $lang = 'ar';
}

$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

$languageFile = __DIR__ . '/../languages/' . $lang . '.php';
$translations = is_file($languageFile) ? require $languageFile : [];
if (!is_array($translations)) {
    $translations = [];
}

/**
 * Translate a key. Falls back to the key itself if missing.
 */
function t(string $key): string
{
    global $translations;
    return $translations[$key] ?? $key;
}
