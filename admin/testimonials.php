<?php
/**
 * Admin — Testimonials list (Stage 4). Delete is POST-only with CSRF.
 * No fake testimonials are ever seeded — the table starts empty.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_login();

$pdo = getPDO();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
    && ($_POST['action'] ?? '') === 'delete'
    && csrf_verify($_POST['csrf_token'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    $row = $pdo->prepare('SELECT image FROM testimonials WHERE id = :id');
    $row->execute([':id' => $id]);
    $old = $row->fetch();
    if ($old && !empty($old['image'])) {
        require_once __DIR__ . '/includes/upload.php';
        admin_delete_upload((string) $old['image']);
    }
    $pdo->prepare('DELETE FROM testimonials WHERE id = :id')->execute([':id' => $id]);
    admin_flash('success', 'Testimonial deleted.');
    redirect('testimonials.php');
}

$testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY created_at DESC')->fetchAll();

$adminPageTitle = 'Testimonials';
$activeNav = 'testimonials';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?php echo count($testimonials); ?> testimonial(s). Only published testimonials appear on the website.</p>
    <a class="btn btn-primary-admin" href="add-testimonial.php">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Testimonial
    </a>
</div>

<div class="admin-table-wrap">
    <?php if (empty($testimonials)): ?>
        <p class="text-muted p-4 mb-0">No testimonials yet. Add real customer reviews here — never invent customer names or reviews.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Customer</th><th>Review (EN)</th><th>Rating</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $t): ?>
                        <tr>
                            <td>
                                <?php if (!empty($t['image'])): ?>
                                <img class="admin-thumb me-2" src="<?php echo e(admin_img($t['image'])); ?>" alt="">
                                <?php endif; ?>
                                <strong><?php echo e($t['customer_name']); ?></strong>
                                <?php if (!empty($t['location'])): ?><br><small class="text-muted"><?php echo e($t['location']); ?></small><?php endif; ?>
                            </td>
                            <td style="max-width:340px;"><?php echo nl2br(e($t['review_en'])); ?></td>
                            <td>
                                <?php if ($t['rating'] !== null): ?>
                                    <span class="text-warning"><?php echo str_repeat('★', (int) $t['rating']); ?></span>
                                    <span class="text-muted"><?php echo (int) $t['rating']; ?>/5</span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $t['status'] === 'published' ? 'success' : 'secondary'; ?>">
                                    <?php echo e(ucfirst($t['status'])); ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="edit-testimonial.php?id=<?php echo (int) $t['id']; ?>">Edit</a>
                                <form class="d-inline" method="post" action="testimonials.php" data-confirm="Delete this testimonial? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $t['id']; ?>">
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
