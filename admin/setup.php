<?php
/**
 * Secure first-admin setup (Stage 4).
 *
 * Works ONLY while the admins table is empty. As soon as one admin
 * exists this page refuses to run — so it can never be used to create
 * a second account or to reset an existing one.
 *
 * There is NO default username or password anywhere in the code.
 * The owner chooses the credentials here, they are stored only as a
 * password_hash(), and this file must be DELETED immediately afterwards.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

$blocked = false;
$error = '';
$success = false;

try {
    $pdo = getPDO();
    $adminCount = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($adminCount > 0) {
        $blocked = true;
    }
} catch (Throwable $e) {
    error_log('Admin setup DB error: ' . $e->getMessage());
    $error = 'Database connection failed. Import database.sql first, then try again.';
    $blocked = true;
}

$username = '';
if (!$blocked && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $error = 'Security check failed. Please try again.';
    } elseif (mb_strlen($username, 'UTF-8') < 3 || mb_strlen($username, 'UTF-8') > 50
        || !preg_match('/^[A-Za-z0-9_.-]+$/', $username)) {
        $error = 'Username must be 3–50 characters: letters, numbers, dot, dash or underscore only.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (mb_strlen($password, 'UTF-8') < 10
        || !preg_match('/[a-z]/', $password)
        || !preg_match('/[A-Z]/', $password)
        || !preg_match('/[0-9]/', $password)) {
        $error = 'Password must be at least 10 characters and contain a lowercase letter, an uppercase letter and a number.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO admins (username, password_hash) VALUES (:u, :h)'
            );
            $stmt->execute([':u' => $username, ':h' => password_hash($password, PASSWORD_DEFAULT)]);
            $success = true;
        } catch (Throwable $e) {
            error_log('Admin setup insert failed: ' . $e->getMessage());
            $error = 'Could not create the admin account. The username may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Setup — Stone &amp; Marble Specialist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="text-center mb-3">
            <span class="admin-brand-mark"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
            <h1 class="mt-3">Create Admin Account</h1>
            <p class="text-muted">First-time setup only</p>
        </div>

        <?php if ($blocked): ?>
            <div class="alert alert-warning" role="alert">
                <?php echo $error !== '' ? e($error) : 'An admin account already exists. This setup page is disabled.'; ?>
            </div>
            <p class="text-center mb-0"><a href="login.php">Go to login &rarr;</a></p>
        <?php elseif ($success): ?>
            <div class="alert alert-success" role="alert">
                Admin account <strong><?php echo e($username); ?></strong> was created.
            </div>
            <div class="alert alert-danger" role="alert">
                <strong>Important:</strong> delete <code>admin/setup.php</code> from the
                server now. As long as this file exists, anyone who finds it can
                see that setup is closed — but removing it is still required
                good practice.
            </div>
            <p class="text-center mb-0"><a href="login.php">Go to login &rarr;</a></p>
        <?php else: ?>
            <p class="text-muted">
                Choose a username and a strong password (at least 10 characters,
                with a lowercase letter, an uppercase letter and a number).
                The password is stored only as a secure hash — never in plain text.
            </p>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
            <?php endif; ?>
            <form method="post" action="setup.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" type="text" id="username" name="username"
                           value="<?php echo e($username); ?>" required autocomplete="off" autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password"
                           required autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password_confirm">Confirm password</label>
                    <input class="form-control" type="password" id="password_confirm" name="password_confirm"
                           required autocomplete="new-password">
                </div>
                <button class="btn w-100" type="submit" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;">
                    Create Admin Account
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
