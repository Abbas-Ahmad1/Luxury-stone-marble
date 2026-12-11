<?php
/**
 * Admin dashboard (Stage 4): overview cards, quotations-by-status chart
 * (real data, plain CSS bars — no fake data), recent quotations and
 * recent messages.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_login();

$pdo = getPDO();

$stats = [
    'services' => (int) $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'services_published' => (int) $pdo->query("SELECT COUNT(*) FROM services WHERE status = 'published'")->fetchColumn(),
    'projects' => (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
    'gallery' => (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'quotations_new' => (int) $pdo->query("SELECT COUNT(*) FROM quotations WHERE status = 'pending'")->fetchColumn(),
    'quotations_total' => (int) $pdo->query('SELECT COUNT(*) FROM quotations')->fetchColumn(),
    'messages_unread' => (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
    'testimonials' => (int) $pdo->query('SELECT COUNT(*) FROM testimonials')->fetchColumn(),
    'testimonials_published' => (int) $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'published'")->fetchColumn(),
];

$byStatus = [];
$stmt = $pdo->query('SELECT status, COUNT(*) AS c FROM quotations GROUP BY status');
foreach ($stmt->fetchAll() as $row) {
    $byStatus[$row['status']] = (int) $row['c'];
}
foreach (['pending', 'contacted', 'completed'] as $s) {
    $byStatus[$s] = $byStatus[$s] ?? 0;
}
$maxStatus = max(1, max($byStatus));

$recentQuotes = $pdo->query(
    'SELECT q.*, s.title_en AS service_en FROM quotations q
     LEFT JOIN services s ON s.id = q.service_id
     ORDER BY q.created_at DESC LIMIT 5'
)->fetchAll();

$recentMessages = $pdo->query(
    'SELECT * FROM messages ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

$adminPageTitle = 'Dashboard';
$activeNav = 'dashboard';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Services', $stats['services'], $stats['services_published'] . ' published', 'fa-solid fa-border-all', 'services.php'],
        ['Projects', $stats['projects'], 'Total projects', 'fa-solid fa-building', 'projects.php'],
        ['Gallery Images', $stats['gallery'], 'Total images', 'fa-solid fa-images', 'gallery.php'],
        ['New Quotations', $stats['quotations_new'], $stats['quotations_total'] . ' total', 'fa-solid fa-file-invoice', 'quotations.php'],
        ['Unread Messages', $stats['messages_unread'], 'Total messages', 'fa-solid fa-envelope', 'messages.php'],
        ['Testimonials', $stats['testimonials'], $stats['testimonials_published'] . ' published', 'fa-solid fa-star', 'testimonials.php'],
    ];
    foreach ($cards as [$label, $number, $sub, $icon, $link]) {
        echo '<div class="col-6 col-lg-4 col-xl-2"><div class="admin-card admin-form-card">';
        echo '<div class="d-flex justify-content-between align-items-start">';
        echo '<span class="admin-stat-number">' . (int) $number . '</span>';
        echo '<i class="' . e($icon) . ' admin-stat-icon" aria-hidden="true"></i></div>';
        echo '<div class="admin-stat-label">' . e($label) . '</div>';
        echo '<div class="text-muted small">' . e($sub) . '</div>';
        echo '<a href="' . e($link) . '" class="stretched-link" aria-label="Open ' . e($label) . '"></a>';
        echo '</div></div>';
    }
    ?>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="admin-card admin-form-card">
            <h2 class="h5 mb-3">Quotations by Status</h2>
            <?php if ($stats['quotations_total'] === 0): ?>
                <p class="text-muted mb-0">No quotations yet. When customers submit the
                Request a Quote form, their requests will appear here.</p>
            <?php else: ?>
                <?php foreach (['pending' => 'Pending', 'contacted' => 'Contacted', 'completed' => 'Completed'] as $key => $label): ?>
                    <div class="chart-bar-row">
                        <span class="chart-bar-label"><?php echo e($label); ?></span>
                        <span class="chart-bar-track">
                            <span class="chart-bar-fill d-block" style="width: <?php echo (int) round($byStatus[$key] / $maxStatus * 100); ?>%;"></span>
                        </span>
                        <span class="chart-bar-count"><?php echo (int) $byStatus[$key]; ?></span>
                    </div>
                <?php endforeach; ?>
                <p class="text-muted small mb-0">Total: <?php echo (int) $stats['quotations_total']; ?> quotations.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-card admin-form-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Recent Quotations</h2>
                <a href="quotations.php" class="btn btn-sm btn-outline-secondary">View all</a>
            </div>
            <?php if (empty($recentQuotes)): ?>
                <p class="text-muted mb-0">No quotations yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>Customer</th><th>Phone</th><th>Service</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentQuotes as $q): ?>
                                <tr>
                                    <td><?php echo e($q['customer_name']); ?><br><small class="text-muted"><?php echo e($q['city']); ?></small></td>
                                    <td dir="ltr"><?php echo e($q['phone']); ?></td>
                                    <td><?php echo e($q['service_en'] ?? '—'); ?></td>
                                    <td><span class="badge bg-<?php echo $q['status'] === 'pending' ? 'warning text-dark' : ($q['status'] === 'contacted' ? 'info text-dark' : 'success'); ?>"><?php echo e(ucfirst($q['status'])); ?></span></td>
                                    <td><?php echo e(date('d M Y', strtotime((string) $q['created_at']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="admin-card admin-form-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Recent Messages</h2>
                <a href="messages.php" class="btn btn-sm btn-outline-secondary">View all</a>
            </div>
            <?php if (empty($recentMessages)): ?>
                <p class="text-muted mb-0">No messages. The messages table is empty — messages will appear here when customers send them.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($recentMessages as $m): ?>
                        <li class="list-group-item d-flex justify-content-between gap-3">
                            <span><strong><?php echo e($m['name']); ?></strong> — <?php echo e(mb_strimwidth((string) $m['message'], 0, 120, '…')); ?></span>
                            <span class="text-muted small text-nowrap"><?php echo e(date('d M Y', strtotime((string) $m['created_at']))); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
