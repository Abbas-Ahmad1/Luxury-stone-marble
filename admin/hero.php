<?php
/**
 * Admin — Hero Section (client update).
 * Dedicated page/form for the homepage hero: image upload +
 * title/description in Arabic and English, stored in the existing
 * hero_* settings keys (same keys Settings uses, so both stay in sync).
 * Login + CSRF + secure upload helper; no default credentials.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$fields = ['hero_title_ar', 'hero_title_en', 'hero_description_ar', 'hero_description_en'];
$values = [];
foreach ($fields as $f) {
    $values[$f] = admin_get_setting($f, '');
}
$values['hero_image'] = admin_get_setting('hero_image', '');
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach ($fields as $f) {
            $values[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        foreach (['hero_title_ar', 'hero_title_en'] as $h) {
            if ($values[$h] !== '' && (mb_strlen($values[$h], 'UTF-8') < 2 || mb_strlen($values[$h], 'UTF-8') > 255)) {
                $errors[$h] = 'Hero title must be 2–255 characters.';
            }
        }
        foreach (['hero_description_ar', 'hero_description_en'] as $h) {
            if (mb_strlen($values[$h], 'UTF-8') > 500) {
                $errors[$h] = 'Hero description must be 500 characters or less.';
            }
        }

        $heroImagePath = $values['hero_image'];
        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['hero_image'] ?? [], 'hero', $values['hero_image'] !== '' ? $values['hero_image'] : null);
            if ($upload['error'] !== null) {
                $errors['hero_image'] = $upload['error'];
            } else {
                $heroImagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            $pdo = getPDO();
            $pdo->beginTransaction();
            try {
                foreach ($fields as $f) {
                    admin_set_setting($f, $values[$f]);
                }
                admin_set_setting('hero_image', $heroImagePath ?? '');
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                error_log('Admin hero save failed: ' . $e->getMessage());
                $errors['form'] = 'Could not save the hero section. Please try again.';
            }
            if (empty($errors)) {
                admin_flash('success', 'Hero section saved.');
                redirect('hero.php');
            }
        }
    }
}

$adminPageTitle = 'Hero Section';
$activeNav = 'hero';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors['form']); ?></div>
<?php endif; ?>

<form method="post" action="hero.php" enctype="multipart/form-data" novalidate data-validate>
    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">Homepage Hero</h2>
        <p class="text-muted">This controls the hero image, title and description on index.php. Leave the image empty to keep the current one.</p>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="hero_image">Hero image (JPG, PNG or WebP, max 2 MB)</label>
                <?php if (!empty($values['hero_image'])): ?>
                    <div class="mb-2"><img src="<?php echo e(admin_img($values['hero_image'])); ?>" alt="Current hero image" style="max-height:120px;border-radius:8px;"></div>
                <?php endif; ?>
                <input class="form-control <?php echo isset($errors['hero_image']) ? 'is-invalid' : ''; ?>" type="file" id="hero_image" name="hero_image" accept=".jpg,.jpeg,.png,.webp">
                <?php if (isset($errors['hero_image'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_image']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_title_en">Hero title (English)</label>
                <input class="form-control <?php echo isset($errors['hero_title_en']) ? 'is-invalid' : ''; ?>" type="text" id="hero_title_en" name="hero_title_en" maxlength="255" value="<?php echo e($values['hero_title_en']); ?>">
                <?php if (isset($errors['hero_title_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_title_en']); ?></div><?php endif; ?>
                <label class="form-label mt-3" for="hero_title_ar">Hero title (Arabic)</label>
                <input class="form-control <?php echo isset($errors['hero_title_ar']) ? 'is-invalid' : ''; ?>" type="text" id="hero_title_ar" name="hero_title_ar" maxlength="255" value="<?php echo e($values['hero_title_ar']); ?>" dir="rtl">
                <?php if (isset($errors['hero_title_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_title_ar']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_description_en">Hero description (English)</label>
                <textarea class="form-control <?php echo isset($errors['hero_description_en']) ? 'is-invalid' : ''; ?>" id="hero_description_en" name="hero_description_en" rows="3" maxlength="500"><?php echo e($values['hero_description_en']); ?></textarea>
                <?php if (isset($errors['hero_description_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_description_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_description_ar">Hero description (Arabic)</label>
                <textarea class="form-control <?php echo isset($errors['hero_description_ar']) ? 'is-invalid' : ''; ?>" id="hero_description_ar" name="hero_description_ar" rows="3" maxlength="500" dir="rtl"><?php echo e($values['hero_description_ar']); ?></textarea>
                <?php if (isset($errors['hero_description_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_description_ar']); ?></div><?php endif; ?>
            </div>
        </div>
    </div>
    <button class="btn btn-primary-admin" type="submit">Save Hero Section</button>
</form>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
