<?php
/**
 * Admin — Services list (Stage 4).
 * Delete is POST-only with CSRF; the service image file is removed too.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
    && ($_POST['action'] ?? '') === 'delete'
    && csrf_verify($_POST['csrf_token'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT image FROM services WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        $pdo->prepare('DELETE FROM services WHERE id = :id')->execute([':id' => $id]);
        if (!empty($row['image'])) {
            admin_delete_upload((string) $row['image']);
        }
        admin_flash('success', 'Service deleted.');
    }
    redirect('services.php');
}

$services = $pdo->query('SELECT * FROM services ORDER BY sort_order ASC, id ASC')->fetchAll();

$adminPageTitle = 'Services';
$activeNav = 'services';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?php echo count($services); ?> service(s). Published services appear on the website.</p>
    <a class="btn btn-gold" href="add-service.php" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Service
    </a>
</div>

<div class="admin-table-wrap">
    <?php if (empty($services)): ?>
        <p class="text-muted p-4 mb-0">No services yet. <a href="add-service.php">Add the first service</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Image</th><th>Title (EN / AR)</th><th>Status</th><th>Order</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $s): ?>
                        <tr>
                            <td>
                                <?php if (!empty($s['image'])): ?>
                                    <img class="admin-thumb" src="<?php echo e(admin_img((string) $s['image'])); ?>" alt="">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo e($s['title_en']); ?></strong><br>
                                <span class="text-muted"><?php echo e($s['title_ar']); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $s['status'] === 'published' ? 'success' : 'secondary'; ?>">
                                    <?php echo e(ucfirst($s['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo (int) $s['sort_order']; ?></td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="edit-service.php?id=<?php echo (int) $s['id']; ?>">Edit</a>
                                <a class="btn btn-sm btn-outline-secondary" href="../service-details.php?id=<?php echo (int) $s['id']; ?>" target="_blank" rel="noopener">View</a>
                                <form class="d-inline" method="post" action="services.php" data-confirm="Delete this service? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $s['id']; ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
