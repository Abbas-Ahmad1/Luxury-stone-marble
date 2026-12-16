<?php
/**
 * Admin — About Page (client update).
 * Dedicated page/form for about.php: image upload + title/text in
 * Arabic and English, stored in about_* settings keys (migration 003).
 * Login + CSRF + secure upload helper; no invented company history.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$fields = ['about_title_ar', 'about_title_en', 'about_text_ar', 'about_text_en'];
$values = [];
foreach ($fields as $f) {
    $values[$f] = admin_get_setting($f, '');
}
$values['about_image'] = admin_get_setting('about_image', '');
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach ($fields as $f) {
            $values[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        foreach (['about_title_ar', 'about_title_en'] as $h) {
            if ($values[$h] !== '' && (mb_strlen($values[$h], 'UTF-8') < 2 || mb_strlen($values[$h], 'UTF-8') > 255)) {
                $errors[$h] = 'About title must be 2–255 characters.';
            }
        }
        foreach (['about_text_ar', 'about_text_en'] as $h) {
            if (mb_strlen($values[$h], 'UTF-8') > 2000) {
                $errors[$h] = 'About text must be 2000 characters or less.';
            }
        }

        $aboutImagePath = $values['about_image'];
        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['about_image'] ?? [], 'about', $values['about_image'] !== '' ? $values['about_image'] : null);
            if ($upload['error'] !== null) {
                $errors['about_image'] = $upload['error'];
            } else {
                $aboutImagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            $pdo = getPDO();
            $pdo->beginTransaction();
            try {
                foreach ($fields as $f) {
                    admin_set_setting($f, $values[$f]);
                }
                admin_set_setting('about_image', $aboutImagePath ?? '');
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                error_log('Admin about save failed: ' . $e->getMessage());
                $errors['form'] = 'Could not save the About page. Please try again.';
            }
            if (empty($errors)) {
                admin_flash('success', 'About page saved.');
                redirect('about.php');
            }
        }
    }
}

$adminPageTitle = 'About Page';
$activeNav = 'about';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors['form']); ?></div>
<?php endif; ?>

<form method="post" action="about.php" enctype="multipart/form-data" novalidate data-validate>
    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">About Page Content</h2>
        <p class="text-muted">This controls the image, title and main text on about.php. Leave the image empty to keep the current one. Enter only real company information.</p>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="about_image">About image (JPG, PNG or WebP, max 2 MB)</label>
                <?php if (!empty($values['about_image'])): ?>
                    <div class="mb-2"><img src="<?php echo e(admin_img($values['about_image'])); ?>" alt="Current About image" style="max-height:120px;border-radius:8px;"></div>
                <?php endif; ?>
                <input class="form-control <?php echo isset($errors['about_image']) ? 'is-invalid' : ''; ?>" type="file" id="about_image" name="about_image" accept=".jpg,.jpeg,.png,.webp">
                <?php if (isset($errors['about_image'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['about_image']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_title_en">About title (English)</label>
                <input class="form-control <?php echo isset($errors['about_title_en']) ? 'is-invalid' : ''; ?>" type="text" id="about_title_en" name="about_title_en" maxlength="255" value="<?php echo e($values['about_title_en']); ?>">
                <?php if (isset($errors['about_title_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['about_title_en']); ?></div><?php endif; ?>
                <label class="form-label mt-3" for="about_title_ar">About title (Arabic)</label>
                <input class="form-control <?php echo isset($errors['about_title_ar']) ? 'is-invalid' : ''; ?>" type="text" id="about_title_ar" name="about_title_ar" maxlength="255" value="<?php echo e($values['about_title_ar']); ?>" dir="rtl">
                <?php if (isset($errors['about_title_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['about_title_ar']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_text_en">About text (English)</label>
                <textarea class="form-control <?php echo isset($errors['about_text_en']) ? 'is-invalid' : ''; ?>" id="about_text_en" name="about_text_en" rows="5" maxlength="2000"><?php echo e($values['about_text_en']); ?></textarea>
                <?php if (isset($errors['about_text_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['about_text_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_text_ar">About text (Arabic)</label>
                <textarea class="form-control <?php echo isset($errors['about_text_ar']) ? 'is-invalid' : ''; ?>" id="about_text_ar" name="about_text_ar" rows="5" maxlength="2000" dir="rtl"><?php echo e($values['about_text_ar']); ?></textarea>
                <?php if (isset($errors['about_text_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['about_text_ar']); ?></div><?php endif; ?>
            </div>
        </div>
    </div>
    <button class="btn btn-primary-admin" type="submit">Save About Page</button>
</form>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
