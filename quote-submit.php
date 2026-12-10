<?php
/**
 * Quotation form backend (Stage 3).
 *
 * Accepts POST from the quote modal. Works two ways:
 *  - AJAX (fetch with X-Requested-With: XMLHttpRequest): JSON reply.
 *  - Normal POST (no JS): redirect back with flash success / errors.
 *
 * Security — server-side validation is the ONLY validation trusted:
 *  - CSRF token verified (hash_equals via csrf_verify()).
 *  - Honeypot field `website` must stay empty; form must take >= 3 seconds.
 *  - Rate limit: max 5 submissions per IP per hour (file-based, in
 *    sys_get_temp_dir(); no Redis needed).
 *  - Every field validated again on the server (lengths, phone format,
 *    service_id must exist in services or be 0/empty).
 *  - PDO prepared statement only — no user input in SQL strings.
 *  - project_details stored as plain text; escaped on output.
 *  - Errors never expose internals; failures are logged server-side.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/home-data.php';

$isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && str_contains((string) $_SERVER['HTTP_ACCEPT'], 'application/json'));

$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
if (!is_string($referer) || $referer === '' || str_starts_with($referer, 'http')) {
    // Only allow same-site relative redirects; never open-redirect.
    $path = parse_url($referer, PHP_URL_PATH);
    $referer = ($path && str_starts_with($path, '/')) ? $path : 'index.php';
    $query = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_QUERY);
    if ($query) {
        $referer .= '?' . $query;
    }
}

function quote_respond(array $payload, bool $isAjax, string $referer): void
{
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (!empty($payload['success'])) {
        $_SESSION['quote_success'] = true;
        redirect($referer . (str_contains($referer, '?') ? '&' : '?') . 'quote=success#quote');
    }
    $_SESSION['quote_errors'] = $payload['errors'] ?? [];
    $_SESSION['quote_old'] = $payload['old'] ?? [];
    redirect($referer . '#quote');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('index.php');
}

// ---- Collect + trim -------------------------------------------------------
$fullName = trim((string) ($_POST['full_name'] ?? ''));
$phoneRaw = trim((string) ($_POST['phone'] ?? ''));
$city = trim((string) ($_POST['city'] ?? ''));
$serviceRaw = trim((string) ($_POST['service_id'] ?? ''));
$details = trim((string) ($_POST['project_details'] ?? ''));
$honeypot = trim((string) ($_POST['website'] ?? ''));
$formStartedAt = (int) ($_POST['form_started_at'] ?? 0);

$old = [
    'full_name' => $fullName,
    'phone' => $phoneRaw,
    'city' => $city,
    'service_id' => $serviceRaw,
    'project_details' => $details,
];

$errors = [];

// ---- CSRF -----------------------------------------------------------------
if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    $errors['form'] = t('quote_csrf_error');
    quote_respond(['success' => false, 'errors' => $errors, 'old' => $old], $isAjax, $referer);
}

// ---- Spam: honeypot + minimum fill time -----------------------------------
if ($honeypot !== '' || ($formStartedAt > 0 && (time() - $formStartedAt) < 3)) {
    error_log('Quote spam blocked from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    $errors['form'] = t('quote_spam_error');
    quote_respond(['success' => false, 'errors' => $errors, 'old' => $old], $isAjax, $referer);
}

// ---- Rate limit: 5 per IP per hour ----------------------------------------
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/stone_quote_' . md5($ip) . '.json';
$now = time();
$attempts = [];
if (is_file($rateFile)) {
    $decoded = json_decode((string) file_get_contents($rateFile), true);
    if (is_array($decoded)) {
        $attempts = array_values(array_filter($decoded, static fn($ts): bool => is_int($ts) && ($now - $ts) < 3600));
    }
}
if (count($attempts) >= 5) {
    $errors['form'] = t('quote_rate_limit');
    quote_respond(['success' => false, 'errors' => $errors, 'old' => $old], $isAjax, $referer);
}

// ---- Field validation ------------------------------------------------------
if (mb_strlen($fullName, 'UTF-8') < 3 || mb_strlen($fullName, 'UTF-8') > 100) {
    $errors['full_name'] = t('err_name');
}

$phoneDigits = preg_replace('/[^0-9]/', '', $phoneRaw) ?? '';
// Accept Saudi mobiles: 05xxxxxxxx, +9665xxxxxxxx, 9665xxxxxxxx (9-15 digits).
if (mb_strlen($phoneDigits, 'UTF-8') < 9 || mb_strlen($phoneDigits, 'UTF-8') > 15
    || !preg_match('/^(9665|05|5)[0-9]{8,10}$/', $phoneDigits)) {
    $errors['phone'] = t('err_phone');
}

if (mb_strlen($city, 'UTF-8') < 2 || mb_strlen($city, 'UTF-8') > 100) {
    $errors['city'] = t('err_city');
}

$serviceId = 0;
if ($serviceRaw !== '' && $serviceRaw !== '0') {
    if (!ctype_digit($serviceRaw) || find_service((int) $serviceRaw) === null) {
        $errors['service_id'] = t('err_service');
    } else {
        $serviceId = (int) $serviceRaw;
    }
}

if (mb_strlen($details, 'UTF-8') < 10 || mb_strlen($details, 'UTF-8') > 2000) {
    $errors['project_details'] = t('err_details');
}

if (!empty($errors)) {
    quote_respond(['success' => false, 'errors' => $errors, 'old' => $old], $isAjax, $referer);
}

// ---- Insert (PDO prepared statement only) ----------------------------------
try {
    $pdo = db();
    if ($pdo === null) {
        throw new RuntimeException('Database unavailable.');
    }
    $stmt = $pdo->prepare(
        'INSERT INTO quotations (customer_name, phone, city, service_id, project_details, status, created_at)
         VALUES (:name, :phone, :city, :service_id, :details, :status, NOW())'
    );
    $stmt->execute([
        ':name' => $fullName,
        ':phone' => $phoneDigits,
        ':city' => $city,
        ':service_id' => $serviceId > 0 ? $serviceId : null,
        ':details' => $details,
        ':status' => 'pending',
    ]);

    // Record the attempt for rate limiting only after a successful insert.
    $attempts[] = $now;
    @file_put_contents($rateFile, json_encode($attempts), LOCK_EX);

    quote_respond(['success' => true, 'message' => t('validation_success')], $isAjax, $referer);
} catch (Throwable $e) {
    error_log('Quote insert failed: ' . $e->getMessage());
    $errors['form'] = t('quote_db_error');
    quote_respond(['success' => false, 'errors' => $errors, 'old' => $old], $isAjax, $referer);
}
