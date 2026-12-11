<?php
/**
 * Admin login (Stage 4).
 *
 * - CSRF protected; rate limited (5 failed attempts per IP+username
 *   per 15 minutes). The error message never reveals whether the
 *   username or the password was wrong.
 * - On success the session ID is regenerated and the admin is sent to
 *   the dashboard (or to the page they originally requested).
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

if (admin_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $error = 'Security check failed. Please try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } elseif (admin_rate_blocked($ip, $username)) {
        $error = 'Too many failed login attempts. Please wait 15 minutes and try again.';
        error_log('Admin login rate-limited for IP ' . $ip);
    } else {
        try {
            $pdo = getPDO();
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();
        } catch (Throwable $e) {
            error_log('Admin login DB error: ' . $e->getMessage());
            $admin = false;
        }

        if ($admin && password_verify($password, (string) $admin['password_hash'])) {
            admin_rate_clear($ip, $username);
            admin_login((int) $admin['id'], (string) $admin['username']);
            $target = $_SESSION['admin_redirect'] ?? 'dashboard.php';
            unset($_SESSION['admin_redirect']);
            // Only allow same-site relative redirects.
            if (!is_string($target) || $target === '' || str_starts_with($target, 'http')) {
                $target = 'dashboard.php';
            }
            redirect($target);
        }

        admin_rate_record_failure($ip, $username);
        // Generic message on purpose: do not reveal which field failed.
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — <?php echo e(admin_get_setting('business_name_en', 'Stone & Marble Specialist')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../assets/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="../assets/favicon.svg">
    <link href="assets/css/admin.css" rel="stylesheet">
    <link href="assets/css/admin-forms.css" rel="stylesheet">
</head>
<body>
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="text-center mb-3">
            <span class="admin-brand-mark"><i class="fa-solid fa-gem" aria-hidden="true"></i></span>
            <h1 class="mt-3">Admin Login</h1>
            <p class="text-muted">Stone &amp; Marble Specialist</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" type="text" id="username" name="username"
                       value="<?php echo e($username); ?>" required autocomplete="username" autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <input class="form-control" type="password" id="password" name="password"
                           required autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                            aria-label="Show password" aria-pressed="false">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <button class="btn btn-primary-admin w-100" type="submit">
                <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Login
            </button>
        </form>

        <p class="text-center mt-3 mb-0">
            <a href="../index.php">&larr; Back to website</a>
        </p>
        <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!btn || !input) { return; }
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                btn.querySelector('i').className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            });
        })();
        </script>
    </div>
</div>
</body>
</html>
