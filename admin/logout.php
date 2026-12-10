<?php
/**
 * Admin logout (Stage 4): destroy the session and return to login.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

admin_logout();
redirect('login.php');
