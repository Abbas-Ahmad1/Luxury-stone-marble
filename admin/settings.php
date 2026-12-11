<?php
/**
 * Admin — Settings (Stage 4).
 * Business descriptions (AR/EN), WhatsApp/phone, location, social links,
 * logo upload, SEO title/description, and the four statistics.
 * Everything is stored in the settings table and read live by the
 * public site (see site_setting() in includes/functions.php).
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();

$fields = [
    'business_name_ar', 'business_name_en', 'tagline_ar', 'tagline_en',
    'whatsapp', 'phone', 'location_ar', 'location_en',
    'seo_title_ar', 'seo_title_en', 'seo_description_ar', 'seo_description_en',
    'social_facebook', 'social_instagram', 'social_x', 'social_linkedin',
    'stats_services', 'stats_projects', 'stats_experience', 'stats_support',
    'hero_title_ar', 'hero_title_en', 'hero_description_ar', 'hero_description_en',
];
$values = [];
foreach ($fields as $f) {
    $values[$f] = admin_get_setting($f, '');
}
$values['logo'] = admin_get_setting('logo', '');
$values['hero_image'] = admin_get_setting('hero_image', '');
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach ($fields as $f) {
            $values[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        foreach (['stats_services', 'stats_projects', 'stats_experience', 'stats_support'] as $s) {
            if ($values[$s] === '' || !ctype_digit($values[$s])) {
                $errors[$s] = 'Statistics must be whole numbers (0 or more).';
            }
        }
        foreach (['whatsapp', 'phone'] as $p) {
            $digits = preg_replace('/[^0-9]/', '', $values[$p]) ?? '';
            if ($values[$p] !== '' && (mb_strlen($digits, 'UTF-8') < 9 || mb_strlen($digits, 'UTF-8') > 15)) {
                $errors[$p] = 'Phone number must be 9–15 digits.';
            }
        }
        foreach (['social_facebook', 'social_instagram', 'social_x', 'social_linkedin'] as $s) {
            if ($values[$s] !== '' && filter_var($values[$s], FILTER_VALIDATE_URL) === false) {
                $errors[$s] = 'Please enter a full URL starting with https://';
            }
        }
        foreach (['business_name_ar', 'business_name_en'] as $b) {
            if (mb_strlen($values[$b], 'UTF-8') < 2 || mb_strlen($values[$b], 'UTF-8') > 255) {
                $errors[$b] = 'Business name must be 2–255 characters.';
            }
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

        $logoPath = $values['logo'];
        $heroImagePath = $values['hero_image'];
        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['logo'] ?? [], 'logo', $values['logo'] !== '' ? $values['logo'] : null);
            if ($upload['error'] !== null) {
                $errors['logo'] = $upload['error'];
            } else {
                $logoPath = $upload['path'];
            }
        }
        if (empty($errors)) {
            $heroUpload = admin_upload_image($_FILES['hero_image'] ?? [], 'hero', $values['hero_image'] !== '' ? $values['hero_image'] : null);
            if ($heroUpload['error'] !== null) {
                $errors['hero_image'] = $heroUpload['error'];
            } else {
                $heroImagePath = $heroUpload['path'];
            }
        }

        if (empty($errors)) {
            $pdo->beginTransaction();
            try {
                foreach ($fields as $f) {
                    admin_set_setting($f, $values[$f]);
                }
                admin_set_setting('logo', $logoPath ?? '');
                admin_set_setting('hero_image', $heroImagePath ?? '');
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                error_log('Admin settings save failed: ' . $e->getMessage());
                $errors['form'] = 'Could not save settings. Please try again.';
            }
            if (empty($errors)) {
                $values['logo'] = $logoPath ?? '';
                $values['hero_image'] = $heroImagePath ?? '';
                admin_flash('success', 'Settings saved.');
                redirect('settings.php');
            }
        }
    }
}

$adminPageTitle = 'Settings';
$activeNav = 'settings';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors['form']); ?></div>
<?php endif; ?>

<form method="post" action="settings.php" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">Business</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="business_name_en">Business name (English)</label>
                <input class="form-control <?php echo isset($errors['business_name_en']) ? 'is-invalid' : ''; ?>" type="text" id="business_name_en" name="business_name_en" value="<?php echo e($values['business_name_en']); ?>" required>
                <?php if (isset($errors['business_name_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['business_name_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="business_name_ar">Business name (Arabic)</label>
                <input class="form-control <?php echo isset($errors['business_name_ar']) ? 'is-invalid' : ''; ?>" type="text" id="business_name_ar" name="business_name_ar" value="<?php echo e($values['business_name_ar']); ?>" dir="rtl" required>
                <?php if (isset($errors['business_name_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['business_name_ar']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tagline_en">Tagline (English)</label>
                <input class="form-control" type="text" id="tagline_en" name="tagline_en" value="<?php echo e($values['tagline_en']); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tagline_ar">Tagline (Arabic)</label>
                <input class="form-control" type="text" id="tagline_ar" name="tagline_ar" value="<?php echo e($values['tagline_ar']); ?>" dir="rtl">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="location_en">Location (English)</label>
                <input class="form-control" type="text" id="location_en" name="location_en" value="<?php echo e($values['location_en']); ?>" placeholder="e.g. Riyadh, Saudi Arabia">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="location_ar">Location (Arabic)</label>
                <input class="form-control" type="text" id="location_ar" name="location_ar" value="<?php echo e($values['location_ar']); ?>" dir="rtl">
            </div>
        </div>
    </div>

    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">Contact</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="whatsapp">WhatsApp number</label>
                <input class="form-control <?php echo isset($errors['whatsapp']) ? 'is-invalid' : ''; ?>" type="text" id="whatsapp" name="whatsapp" value="<?php echo e($values['whatsapp']); ?>" dir="ltr" placeholder="+966500109562">
                <?php if (isset($errors['whatsapp'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['whatsapp']); ?></div><?php endif; ?>
                <p class="form-text">Used by the floating WhatsApp button and the footer.</p>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">Telephone number</label>
                <input class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" type="text" id="phone" name="phone" value="<?php echo e($values['phone']); ?>" dir="ltr" placeholder="+966500109562">
                <?php if (isset($errors['phone'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['phone']); ?></div><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">Logo &amp; Social Media</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="logo">Logo (JPG, PNG or WebP, max 2 MB)</label>
                <?php if (!empty($values['logo'])): ?>
                    <div class="mb-2"><img src="<?php echo e(admin_img($values['logo'])); ?>" alt="Current logo" style="max-height:60px;"></div>
                    <p class="text-muted small">Leave empty to keep the current logo.</p>
                <?php endif; ?>
                <input class="form-control <?php echo isset($errors['logo']) ? 'is-invalid' : ''; ?>" type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp">
                <?php if (isset($errors['logo'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['logo']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_facebook">Facebook URL</label>
                <input class="form-control <?php echo isset($errors['social_facebook']) ? 'is-invalid' : ''; ?>" type="url" id="social_facebook" name="social_facebook" value="<?php echo e($values['social_facebook']); ?>" dir="ltr" placeholder="https://facebook.com/...">
                <?php if (isset($errors['social_facebook'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['social_facebook']); ?></div><?php endif; ?>
                <label class="form-label mt-3" for="social_instagram">Instagram URL</label>
                <input class="form-control <?php echo isset($errors['social_instagram']) ? 'is-invalid' : ''; ?>" type="url" id="social_instagram" name="social_instagram" value="<?php echo e($values['social_instagram']); ?>" dir="ltr" placeholder="https://instagram.com/...">
                <?php if (isset($errors['social_instagram'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['social_instagram']); ?></div><?php endif; ?>
                <label class="form-label mt-3" for="social_x">X (Twitter) URL</label>
                <input class="form-control <?php echo isset($errors['social_x']) ? 'is-invalid' : ''; ?>" type="url" id="social_x" name="social_x" value="<?php echo e($values['social_x']); ?>" dir="ltr" placeholder="https://x.com/...">
                <?php if (isset($errors['social_x'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['social_x']); ?></div><?php endif; ?>
                <label class="form-label mt-3" for="social_linkedin">LinkedIn URL</label>
                <input class="form-control <?php echo isset($errors['social_linkedin']) ? 'is-invalid' : ''; ?>" type="url" id="social_linkedin" name="social_linkedin" value="<?php echo e($values['social_linkedin']); ?>" dir="ltr" placeholder="https://linkedin.com/...">
                <?php if (isset($errors['social_linkedin'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['social_linkedin']); ?></div><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">Hero Section (homepage)</h2>
        <p class="text-muted">The hero image, title and description come from here. Leave empty to keep the current hero.</p>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="hero_image">Hero image (JPG, PNG or WebP, max 2 MB)</label>
                <?php if (!empty($values['hero_image'])): ?>
                    <div class="mb-2"><img src="<?php echo e(admin_img($values['hero_image'])); ?>" alt="Current hero image" style="max-height:90px;border-radius:8px;"></div>
                    <p class="text-muted small">Leave empty to keep the current hero image.</p>
                <?php endif; ?>
                <input class="form-control <?php echo isset($errors['hero_image']) ? 'is-invalid' : ''; ?>" type="file" id="hero_image" name="hero_image" accept=".jpg,.jpeg,.png,.webp">
                <?php if (isset($errors['hero_image'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_image']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_title_en">Hero title (English)</label>
                <input class="form-control <?php echo isset($errors['hero_title_en']) ? 'is-invalid' : ''; ?>" type="text" id="hero_title_en" name="hero_title_en" value="<?php echo e($values['hero_title_en']); ?>">
                <?php if (isset($errors['hero_title_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_title_en']); ?></div><?php endif; ?>
                <label class="form-label mt-3" for="hero_title_ar">Hero title (Arabic)</label>
                <input class="form-control <?php echo isset($errors['hero_title_ar']) ? 'is-invalid' : ''; ?>" type="text" id="hero_title_ar" name="hero_title_ar" value="<?php echo e($values['hero_title_ar']); ?>" dir="rtl">
                <?php if (isset($errors['hero_title_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_title_ar']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_description_en">Hero description (English)</label>
                <textarea class="form-control <?php echo isset($errors['hero_description_en']) ? 'is-invalid' : ''; ?>" id="hero_description_en" name="hero_description_en" rows="3"><?php echo e($values['hero_description_en']); ?></textarea>
                <?php if (isset($errors['hero_description_en'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_description_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_description_ar">Hero description (Arabic)</label>
                <textarea class="form-control <?php echo isset($errors['hero_description_ar']) ? 'is-invalid' : ''; ?>" id="hero_description_ar" name="hero_description_ar" rows="3" dir="rtl"><?php echo e($values['hero_description_ar']); ?></textarea>
                <?php if (isset($errors['hero_description_ar'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['hero_description_ar']); ?></div><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">Statistics (shown on the homepage)</h2>
        <p class="text-muted">Enter real figures only. These are placeholders (0) until the owner supplies real numbers.</p>
        <div class="row g-3">
            <?php foreach (['stats_services' => 'Professional Services', 'stats_projects' => 'Completed Projects', 'stats_experience' => 'Years of Experience', 'stats_support' => 'Customer Support'] as $key => $label): ?>
                <div class="col-md-3">
                    <label class="form-label" for="<?php echo e($key); ?>"><?php echo e($label); ?></label>
                    <input class="form-control <?php echo isset($errors[$key]) ? 'is-invalid' : ''; ?>" type="number" id="<?php echo e($key); ?>" name="<?php echo e($key); ?>" value="<?php echo e($values[$key]); ?>" min="0">
                    <?php if (isset($errors[$key])): ?><div class="invalid-feedback d-block"><?php echo e($errors[$key]); ?></div><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="admin-card mb-3">
        <h2 class="h5 mb-3">SEO</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="seo_title_en">SEO title (English)</label>
                <input class="form-control" type="text" id="seo_title_en" name="seo_title_en" value="<?php echo e($values['seo_title_en']); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="seo_title_ar">SEO title (Arabic)</label>
                <input class="form-control" type="text" id="seo_title_ar" name="seo_title_ar" value="<?php echo e($values['seo_title_ar']); ?>" dir="rtl">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="seo_description_en">Meta description (English)</label>
                <textarea class="form-control" id="seo_description_en" name="seo_description_en" rows="3"><?php echo e($values['seo_description_en']); ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="seo_description_ar">Meta description (Arabic)</label>
                <textarea class="form-control" id="seo_description_ar" name="seo_description_ar" rows="3" dir="rtl"><?php echo e($values['seo_description_ar']); ?></textarea>
            </div>
        </div>
    </div>

    <button class="btn btn-primary-admin" type="submit">Save Settings</button>
</form>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
