<?php
/**
 * Shared helpers: escaping, CSRF, redirects, contact links.
 */

declare(strict_types=1);

// Official business contact number (from the project brief).
define('BUSINESS_PHONE', '+966500109562');
define('BUSINESS_WHATSAPP', 'https://wa.me/966500109562');
define('BUSINESS_TEL', 'tel:+966500109562');

/**
 * Escape output for HTML (XSS protection).
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Create (or return) the CSRF token for this session.
 */
function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify a submitted CSRF token.
 */
function csrf_verify(?string $token): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $expected = $_SESSION['csrf_token'] ?? '';
    if ($expected === '' || $token === null || $token === '') {
        return false;
    }
    return hash_equals($expected, $token);
}

/**
 * Return a previously submitted value (for repopulating forms).
 * Checks the quote-form session flash first (after a non-AJAX redirect),
 * then the current POST data.
 */
function old(string $key, string $default = ''): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['quote_old'][$key])) {
        return (string) $_SESSION['quote_old'][$key];
    }
    return $_POST[$key] ?? $default;
}

/** Field errors from the last quote submission (flash, cleared on read).
 * quote_old is left in place so old() can still repopulate the form
 * on the same page load; the modal clears it after rendering. */
function quote_errors(): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $errors = $_SESSION['quote_errors'] ?? [];
    unset($_SESSION['quote_errors']);
    return is_array($errors) ? $errors : [];
}

/** Clear the quote-form old-input flash (call after the form renders). */
function quote_clear_old(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    unset($_SESSION['quote_old']);
}

/** Whether the last quote submission succeeded (flash, cleared on read). */
function quote_success(): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $ok = !empty($_SESSION['quote_success']);
    unset($_SESSION['quote_success']);
    return $ok;
}

/**
 * Redirect and stop execution.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Base URL of the current request (no trailing slash).
 * Works under XAMPP at http://localhost/stone-marble
 */
function base_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
    // Keep the project folder in the path; strip a trailing /admin segment.
    $dir = preg_replace('#/admin$#', '', $dir) ?? '';
    return $scheme . '://' . $host . $dir;
}

/**
 * Read one value from the settings table (Stage 4).
 * Returns $default when the database is unavailable or the key is unset.
 * Results are cached for the request; safe to call on public pages.
 */
function site_setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            require_once __DIR__ . '/../config/database.php';
            $pdo = getPDO();
            $stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
            foreach ($stmt->fetchAll() as $row) {
                $cache[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
            }
        } catch (Throwable $e) {
            error_log('site_setting read failed: ' . $e->getMessage());
        }
    }
    $value = $cache[$key] ?? $default;
    return $value !== '' ? $value : $default;
}

/** Public contact phone (admin Settings overrides the brief default). */
function contact_phone(): string
{
    return site_setting('phone', BUSINESS_PHONE);
}

/** Public WhatsApp chat URL (admin Settings overrides the brief default). */
function contact_whatsapp(): string
{
    $phone = preg_replace('/[^0-9]/', '', site_setting('whatsapp', BUSINESS_PHONE)) ?? '';
    return $phone !== '' ? 'https://wa.me/' . $phone : BUSINESS_WHATSAPP;
}

/** Public telephone link (admin Settings overrides the brief default). */
function contact_tel(): string
{
    return 'tel:' . contact_phone();
}

/**
 * Current URL with the language parameter replaced, so the language
 * switcher preserves the page the visitor is on.
 */
function url_with_lang(string $newLang): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($uri);
    $query = [];
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $query);
    }
    $query['lang'] = $newLang;
    // Use the real script path, not REQUEST_URI: on a 404 URL such as
    // /marble/index.php89 the script is /marble/404.php, so switching
    // language lands on the working 404 page instead of the bad URL.
    $path = $_SERVER['SCRIPT_NAME'] ?? ($parts['path'] ?? '/');
    return $path . '?' . http_build_query($query);
}

/**
 * First $limit words of a text (client rule: project cards show at
 * least 80 words when the database description has them, otherwise
 * the complete description). Adds an ellipsis only when truncated.
 * Works for Arabic and English (splits on Unicode whitespace).
 * Caller must still escape with e() when printing.
 */
function excerpt_words(?string $text, int $limit = 80): string
{
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)) ?? '');
    if ($text === '' || $limit < 1) {
        return $text;
    }
    $words = preg_split('/\s+/u', $text) ?: [];
    if (count($words) <= $limit) {
        return $text;
    }
    return implode(' ', array_slice($words, 0, $limit)) . ' …';
}

/**
 * Resolve a database image path to a working local URL.
 * - Empty path, or a local file that does not exist on disk
 *   (e.g. a deleted uploads/projects/... file), returns the
 *   professional local fallback placeholder instead of a broken img.
 * - External http(s) URLs stored by the admin are returned unchanged.
 * Paths are relative to the site root (uploads/..., assets/...);
 * header.php sets a <base> tag so they also work on 404 URLs.
 */
function image_url(?string $path, string $fallback = 'assets/img/placeholder-project-1.svg'): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return $fallback;
    }
    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
        return $path;
    }
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    if (str_starts_with($clean, './')) {
        $clean = substr($clean, 2);
    }
    $root = dirname(__DIR__);
    return is_file($root . '/' . $clean) ? $clean : $fallback;
}

/** Safe "M Y" date label; empty string for missing/invalid dates. */
function date_label(?string $date): string
{
    $date = trim((string) $date);
    if ($date === '') {
        return '';
    }
    $ts = strtotime($date);
    return $ts === false ? '' : date('M Y', $ts);
}
