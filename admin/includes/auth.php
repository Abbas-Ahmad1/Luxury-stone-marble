<?php
/**
 * Admin authentication (Stage 4).
 *
 * - Starts the session with secure cookie settings (HttpOnly, SameSite=Lax,
 *   strict mode, cookies only). Must be included before any output.
 * - require_login() guards every admin page.
 * - Login rate limiting: max 5 failed attempts per IP+username per
 *   15 minutes (file-based, in the system temp directory).
 * - Session ID is regenerated after a successful login and on logout.
 * - No credentials are stored here; admins live in the `admins` table
 *   with password_hash() values only.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 0,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
    ]);
}

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/database.php';

define('ADMIN_LOGIN_MAX_ATTEMPTS', 5);
define('ADMIN_LOGIN_WINDOW_SECONDS', 900); // 15 minutes

/** Is an admin currently logged in? */
function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

/** Current admin username, or null. */
function admin_username(): ?string
{
    return admin_logged_in() ? (string) $_SESSION['admin_username'] : null;
}

/** Redirect to the login page unless an admin is logged in. */
function require_login(): void
{
    if (!admin_logged_in()) {
        $_SESSION['admin_redirect'] = $_SERVER['REQUEST_URI'] ?? 'dashboard.php';
        redirect('login.php');
    }
}

/** Log an admin in: regenerate the session ID and store identity. */
function admin_login(int $adminId, string $username): void
{
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $adminId;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_login_at'] = time();
    // Fresh CSRF token for the new session.
    unset($_SESSION['csrf_token']);
}

/** Log out: clear the session completely and redirect to login. */
function admin_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
    session_start([
        'cookie_lifetime' => 0,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
    ]);
    session_regenerate_id(true);
}

// ---- Login rate limiting (file-based) --------------------------------------

function admin_rate_file(string $ip, string $username): string
{
    return sys_get_temp_dir()
        . '/stone_admin_login_' . md5($ip . '|' . mb_strtolower($username, 'UTF-8')) . '.json';
}

function admin_rate_attempts(string $ip, string $username): array
{
    $file = admin_rate_file($ip, $username);
    if (!is_file($file)) {
        return [];
    }
    $decoded = json_decode((string) file_get_contents($file), true);
    if (!is_array($decoded)) {
        return [];
    }
    $now = time();
    return array_values(array_filter(
        $decoded,
        static fn($ts): bool => is_int($ts) && ($now - $ts) < ADMIN_LOGIN_WINDOW_SECONDS
    ));
}

function admin_rate_blocked(string $ip, string $username): bool
{
    return count(admin_rate_attempts($ip, $username)) >= ADMIN_LOGIN_MAX_ATTEMPTS;
}

function admin_rate_record_failure(string $ip, string $username): void
{
    $attempts = admin_rate_attempts($ip, $username);
    $attempts[] = time();
    @file_put_contents(admin_rate_file($ip, $username), json_encode($attempts), LOCK_EX);
}

function admin_rate_clear(string $ip, string $username): void
{
    @unlink(admin_rate_file($ip, $username));
}

// ---- Admin flash messages ---------------------------------------------------

function admin_flash(string $type, string $message): void
{
    $_SESSION['admin_flash'][] = ['type' => $type, 'message' => $message];
}

/** Read and clear queued flash messages. */
function admin_flash_read(): array
{
    $flash = $_SESSION['admin_flash'] ?? [];
    unset($_SESSION['admin_flash']);
    return is_array($flash) ? $flash : [];
}

// ---- Settings helpers (key-value table) ------------------------------------

function admin_get_setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $pdo = getPDO();
            $stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
            foreach ($stmt->fetchAll() as $row) {
                $cache[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
            }
        } catch (Throwable $e) {
            error_log('Admin settings read failed: ' . $e->getMessage());
        }
    }
    return $cache[$key] ?? $default;
}

function admin_set_setting(string $key, string $value): void
{
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value)
         VALUES (:k, :v)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute([':k' => $key, ':v' => $value]);
}

/** Counts shown as sidebar badges. */
function admin_counts(): array
{
    $counts = ['new_quotations' => 0, 'unread_messages' => 0];
    try {
        $pdo = getPDO();
        $counts['new_quotations'] = (int) $pdo->query(
            "SELECT COUNT(*) FROM quotations WHERE status = 'pending'"
        )->fetchColumn();
        $counts['unread_messages'] = (int) $pdo->query(
            'SELECT COUNT(*) FROM messages WHERE is_read = 0'
        )->fetchColumn();
    } catch (Throwable $e) {
        error_log('Admin counts failed: ' . $e->getMessage());
    }
    return $counts;
}

/** Resolve an image path for display inside /admin/ pages. */
function admin_img(string $path): string
{
    if ($path === '') {
        return '';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return '../' . ltrim($path, '/');
}
