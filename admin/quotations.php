<?php
/**
 * Admin — Quotations (Stage 4).
 * View inquiries, read full project details, update status
 * (pending / contacted / completed), delete with confirmation.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_login();

$pdo = getPDO();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM quotations WHERE id = :id')->execute([':id' => $id]);
        admin_flash('success', 'Quotation deleted.');
    } elseif ($action === 'status') {
        $status = (string) ($_POST['status'] ?? '');
        if (in_array($status, ['pending', 'contacted', 'completed'], true)) {
            $pdo->prepare('UPDATE quotations SET status = :st WHERE id = :id')
                ->execute([':st' => $status, ':id' => $id]);
            admin_flash('success', 'Quotation status updated.');
        }
    }
    redirect('quotations.php');
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$total = (int) $pdo->query('SELECT COUNT(*) FROM quotations')->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT q.*, s.title_en AS service_en FROM quotations q
     LEFT JOIN services s ON s.id = q.service_id
     ORDER BY q.created_at DESC LIMIT :lim OFFSET :off'
);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$quotations = $stmt->fetchAll();

$adminPageTitle = 'Quotations';
$activeNav = 'quotations';
require __DIR__ . '/includes/admin-header.php';
?>

<p class="text-muted"><?php echo (int) $total; ?> quotation(s) in total.</p>

<div class="admin-table-wrap">
    <?php if (empty($quotations)): ?>
        <p class="text-muted p-4 mb-0">No quotations yet. When customers submit the Request a Quote form, their requests will appear here.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Customer</th><th>Phone / City</th><th>Service</th><th>Project Details</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($quotations as $q): ?>
                        <tr>
                            <td><strong><?php echo e($q['customer_name']); ?></strong></td>
                            <td><span dir="ltr"><?php echo e($q['phone']); ?></span><br><small class="text-muted"><?php echo e($q['city']); ?></small></td>
                            <td><?php echo e($q['service_en'] ?? '—'); ?></td>
                            <td style="max-width:280px;"><?php echo nl2br(e($q['project_details'])); ?></td>
                            <td>
                                <form method="post" action="quotations.php" class="d-flex gap-1">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="status">
                                    <input type="hidden" name="id" value="<?php echo (int) $q['id']; ?>">
                                    <select class="form-select form-select-sm" name="status" aria-label="Status for quotation <?php echo (int) $q['id']; ?>">
                                        <?php foreach (['pending' => 'Pending', 'contacted' => 'Contacted', 'completed' => 'Completed'] as $val => $label): ?>
                                            <option value="<?php echo e($val); ?>" <?php echo $q['status'] === $val ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Save</button>
                                </form>
                            </td>
                            <td><?php echo e(date('d M Y H:i', strtotime((string) $q['created_at']))); ?></td>
                            <td>
                                <form method="post" action="quotations.php" data-confirm="Delete this quotation? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $q['id']; ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="p-3" aria-label="Quotations pages">
                <ul class="pagination mb-0">
                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                        <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="quotations.php?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
