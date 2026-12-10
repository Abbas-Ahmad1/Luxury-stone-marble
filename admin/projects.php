<?php
/**
 * Admin — Projects list (Stage 4). Delete is POST-only with CSRF;
 * the project image file is removed too.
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
    $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        $pdo->prepare('DELETE FROM projects WHERE id = :id')->execute([':id' => $id]);
        if (!empty($row['image'])) {
            admin_delete_upload((string) $row['image']);
        }
        admin_flash('success', 'Project deleted.');
    }
    redirect('projects.php');
}

$projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();

$adminPageTitle = 'Projects';
$activeNav = 'projects';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?php echo count($projects); ?> project(s). Published projects appear on the website.</p>
    <a class="btn btn-gold" href="add-project.php" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Project
    </a>
</div>

<div class="admin-table-wrap">
    <?php if (empty($projects)): ?>
        <p class="text-muted p-4 mb-0">No projects yet. <a href="add-project.php">Add the first project</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Image</th><th>Title (EN / AR)</th><th>Location</th><th>Category</th><th>Completed</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['image'])): ?>
                                    <img class="admin-thumb" src="<?php echo e(admin_img((string) $p['image'])); ?>" alt="">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo e($p['title_en']); ?></strong><br>
                                <span class="text-muted"><?php echo e($p['title_ar']); ?></span>
                            </td>
                            <td><?php echo e($p['location'] ?? '—'); ?></td>
                            <td><?php echo e($p['category'] ?? '—'); ?></td>
                            <td><?php echo !empty($p['completion_date']) ? e(date('d M Y', strtotime((string) $p['completion_date']))) : '—'; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $p['status'] === 'published' ? 'success' : 'secondary'; ?>">
                                    <?php echo e(ucfirst($p['status'])); ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="edit-project.php?id=<?php echo (int) $p['id']; ?>">Edit</a>
                                <a class="btn btn-sm btn-outline-secondary" href="../project-details.php?id=<?php echo (int) $p['id']; ?>" target="_blank" rel="noopener">View</a>
                                <form class="d-inline" method="post" action="projects.php" data-confirm="Delete this project? This cannot be undone.">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $p['id']; ?>">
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
