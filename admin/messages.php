<?php
/**
 * Admin — Messages (Stage 4).
 * View messages, mark read/unread, delete.
 * The messages table may be empty (there is no public contact form) —
 * that is shown as an empty state, never as invented messages.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_login();

$pdo = getPDO();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM messages WHERE id = :id')->execute([':id' => $id]);
        admin_flash('success', 'Message deleted.');
    } elseif ($action === 'read') {
        $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = :id')->execute([':id' => $id]);
    } elseif ($action === 'unread') {
        $pdo->prepare('UPDATE messages SET is_read = 0 WHERE id = :id')->execute([':id' => $id]);
    }
    redirect('messages.php');
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$total = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT * FROM messages ORDER BY created_at DESC LIMIT :lim OFFSET :off');
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$messages = $stmt->fetchAll();

$adminPageTitle = 'Messages';
$activeNav = 'messages';
require __DIR__ . '/includes/admin-header.php';
?>

<p class="text-muted"><?php echo (int) $total; ?> message(s) in total.</p>

<div class="admin-table-wrap">
    <?php if (empty($messages)): ?>
        <p class="text-muted p-4 mb-0">No messages. The messages table is empty — messages will appear here when customers send them.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Name</th><th>Phone</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $m): ?>
                        <tr class="<?php echo (int) $m['is_read'] === 0 ? 'table-warning' : ''; ?>">
                            <td><strong><?php echo e($m['name']); ?></strong></td>
                            <td><span dir="ltr"><?php echo e($m['phone'] ?? '—'); ?></span></td>
                            <td style="max-width:320px;"><?php echo nl2br(e($m['message'])); ?></td>
                            <td><?php echo (int) $m['is_read'] === 1 ? 'Read' : 'Unread'; ?></td>
                            <td><?php echo e(date('d M Y H:i', strtotime((string) $m['created_at']))); ?></td>
                            <td class="text-nowrap">
                                <form class="d-inline" method="post" action="messages.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="<?php echo (int) $m['is_read'] === 1 ? 'unread' : 'read'; ?>">
                                    <input type="hidden" name="id" value="<?php echo (int) $m['id']; ?>">
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">
                                        Mark <?php echo (int) $m['is_read'] === 1 ? 'Unread' : 'Read'; ?>
                                    </button>
                                </form>
                                <form class="d-inline" method="post" action="messages.php" data-confirm="Delete this message? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $m['id']; ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="p-3" aria-label="Messages pages">
                <ul class="pagination mb-0">
                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                        <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="messages.php?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
