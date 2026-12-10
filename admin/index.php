<?php
/**
 * /admin/ entry point — sends the visitor to the dashboard
 * (which redirects to login when not authenticated).
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
redirect('dashboard.php');
