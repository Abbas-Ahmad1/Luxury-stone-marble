<?php
/**
 * Admin — Edit Service (Stage 4).
 * Same fields as add-service; image upload replaces the old image.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
$stmt->execute([':id' => $id]);
$service = $stmt->fetch();
if (!$service) {
    admin_flash('error', 'Service not found.');
    redirect('services.php');
}

$errors = [];
$values = [
    'title_ar' => (string) $service['title_ar'],
    'title_en' => (string) $service['title_en'],
    'description_ar' => (string) $service['description_ar'],
    'description_en' => (string) $service['description_en'],
    'status' => (string) $service['status'],
    'sort_order' => (string) $service['sort_order'],
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach (array_keys($values) as $k) {
            $values[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if (mb_strlen($values['title_ar'], 'UTF-8') < 3 || mb_strlen($values['title_ar'], 'UTF-8') > 255) {
            $errors['title_ar'] = 'Arabic title must be 3–255 characters.';
        }
        if (mb_strlen($values['title_en'], 'UTF-8') < 3 || mb_strlen($values['title_en'], 'UTF-8') > 255) {
            $errors['title_en'] = 'English title must be 3–255 characters.';
        }
        if (mb_strlen($values['description_ar'], 'UTF-8') < 10) {
            $errors['description_ar'] = 'Arabic description must be at least 10 characters.';
        }
        if (mb_strlen($values['description_en'], 'UTF-8') < 10) {
            $errors['description_en'] = 'English description must be at least 10 characters.';
        }
        if (!in_array($values['status'], ['published', 'draft'], true)) {
            $values['status'] = 'draft';
        }
        if (!ctype_digit($values['sort_order'])) {
            $errors['sort_order'] = 'Sort order must be a whole number.';
        }

        $imagePath = $service['image'];
        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['image'] ?? [], 'services', $service['image'] ? (string) $service['image'] : null);
            if ($upload['error'] !== null) {
                $errors['image'] = $upload['error'];
            } else {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'UPDATE services SET title_ar = :ta, title_en = :te, description_ar = :da,
                 description_en = :de, image = :img, status = :st, sort_order = :so WHERE id = :id'
            );
            $stmt->execute([
                ':ta' => $values['title_ar'], ':te' => $values['title_en'],
                ':da' => $values['description_ar'], ':de' => $values['description_en'],
                ':img' => $imagePath, ':st' => $values['status'], ':so' => (int) $values['sort_order'],
                ':id' => $id,
            ]);
            admin_flash('success', 'Service updated.');
            redirect('services.php');
        }
    }
}

$adminPageTitle = 'Edit Service';
$activeNav = 'services';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors['form']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <form method="post" action="edit-service.php?id=<?php echo (int) $id; ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="title_en">Title (English)</label>
                <input class="form-control <?php echo isset($errors['title_en']) ? 'is-invalid' : ''; ?>" type="text" id="title_en" name="title_en" value="<?php echo e($values['title_en']); ?>" required>
                <?php if (isset($errors['title_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['title_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="title_ar">Title (Arabic)</label>
                <input class="form-control <?php echo isset($errors['title_ar']) ? 'is-invalid' : ''; ?>" type="text" id="title_ar" name="title_ar" value="<?php echo e($values['title_ar']); ?>" dir="rtl" required>
                <?php if (isset($errors['title_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['title_ar']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="description_en">Description (English)</label>
                <textarea class="form-control <?php echo isset($errors['description_en']) ? 'is-invalid' : ''; ?>" id="description_en" name="description_en" rows="5" required><?php echo e($values['description_en']); ?></textarea>
                <?php if (isset($errors['description_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['description_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="description_ar">Description (Arabic)</label>
                <textarea class="form-control <?php echo isset($errors['description_ar']) ? 'is-invalid' : ''; ?>" id="description_ar" name="description_ar" rows="5" dir="rtl" required><?php echo e($values['description_ar']); ?></textarea>
                <?php if (isset($errors['description_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['description_ar']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="image">Image (JPG, PNG or WebP, max 2 MB)</label>
                <?php if (!empty($service['image'])): ?>
                    <div class="mb-2"><img class="admin-thumb" style="width:160px;height:110px;" src="<?php echo e(admin_img((string) $service['image'])); ?>" alt="Current image"></div>
                    <p class="text-muted small">Leave empty to keep the current image.</p>
                <?php endif; ?>
                <input class="form-control <?php echo isset($errors['image']) ? 'is-invalid' : ''; ?>" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#imagePreview">
                <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['image']); ?></div><?php endif; ?>
                <img id="imagePreview" class="admin-thumb mt-2" src="" alt="" style="display:none;width:160px;height:110px;">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?php echo $values['status'] === 'draft' ? 'selected' : ''; ?>>Draft (hidden)</option>
                    <option value="published" <?php echo $values['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="sort_order">Sort order</label>
                <input class="form-control <?php echo isset($errors['sort_order']) ? 'is-invalid' : ''; ?>" type="number" id="sort_order" name="sort_order" value="<?php echo e($values['sort_order']); ?>" min="0">
                <?php if (isset($errors['sort_order'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['sort_order']); ?></div><?php endif; ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-gold" type="submit" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;">Save Changes</button>
            <a class="btn btn-outline-secondary" href="services.php">Cancel</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
