<?php
/**
 * Admin — Gallery list (Stage 4). Delete is POST-only with CSRF;
 * the image file is removed too.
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
    $stmt = $pdo->prepare('SELECT image FROM gallery WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        $pdo->prepare('DELETE FROM gallery WHERE id = :id')->execute([':id' => $id]);
        if (!empty($row['image'])) {
            admin_delete_upload((string) $row['image']);
        }
        admin_flash('success', 'Gallery image deleted.');
    }
    redirect('gallery.php');
}

$images = $pdo->query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC')->fetchAll();

$adminPageTitle = 'Gallery';
$activeNav = 'gallery';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?php echo count($images); ?> image(s). The homepage shows the first 4 published images.</p>
    <a class="btn btn-gold" href="add-gallery.php" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Image
    </a>
</div>

<div class="admin-table-wrap">
    <?php if (empty($images)): ?>
        <p class="text-muted p-4 mb-0">No gallery images yet. <a href="add-gallery.php">Add the first image</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Image</th><th>Caption (EN / AR)</th><th>Category</th><th>Order</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($images as $g): ?>
                        <tr>
                            <td><img class="admin-thumb" src="<?php echo e(admin_img((string) $g['image'])); ?>" alt=""></td>
                            <td>
                                <strong><?php echo e($g['caption_en'] ?? '—'); ?></strong><br>
                                <span class="text-muted"><?php echo e($g['caption_ar'] ?? '—'); ?></span>
                            </td>
                            <td><?php echo e($g['category'] ?? '—'); ?></td>
                            <td><?php echo (int) $g['sort_order']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $g['status'] === 'published' ? 'success' : 'secondary'; ?>">
                                    <?php echo e(ucfirst($g['status'])); ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="edit-gallery.php?id=<?php echo (int) $g['id']; ?>">Edit</a>
                                <form class="d-inline" method="post" action="gallery.php" data-confirm="Delete this image? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $g['id']; ?>">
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
