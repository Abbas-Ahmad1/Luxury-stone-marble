<?php
/**
 * Shared gallery form fields (Stage 4).
 * Used by add-gallery.php and edit-gallery.php.
 * Expects $values, $errors, $isEdit, $currentImage, $formAction.
 */
$galleryCategories = ['facade' => 'Facade', 'flooring' => 'Flooring', 'staircase' => 'Staircase', 'installation' => 'Installation'];
?>
<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors['form']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <form method="post" action="<?php echo e($formAction); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?php echo (int) $values['id']; ?>">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="caption_en">Caption (English)</label>
                <input class="form-control" type="text" id="caption_en" name="caption_en" value="<?php echo e($values['caption_en']); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="caption_ar">Caption (Arabic)</label>
                <input class="form-control" type="text" id="caption_ar" name="caption_ar" value="<?php echo e($values['caption_ar']); ?>" dir="rtl">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="category">Category</label>
                <select class="form-select" id="category" name="category">
                    <?php foreach ($galleryCategories as $slug => $label): ?>
                        <option value="<?php echo e($slug); ?>" <?php echo $values['category'] === $slug ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                    <?php endforeach; ?>
                </select>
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
            <div class="col-md-6">
                <label class="form-label" for="image">Image (JPG, PNG or WebP, max 2 MB)<?php echo $isEdit ? ' — leave empty to keep the current image' : ''; ?></label>
                <?php if ($isEdit && !empty($currentImage)): ?>
                    <div class="mb-2"><img class="admin-thumb" style="width:160px;height:110px;" src="<?php echo e(admin_img($currentImage)); ?>" alt="Current image"></div>
                <?php endif; ?>
                <input class="form-control <?php echo isset($errors['image']) ? 'is-invalid' : ''; ?>" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#imagePreview" <?php echo $isEdit ? '' : 'required'; ?>>
                <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['image']); ?></div><?php endif; ?>
                <img id="imagePreview" class="admin-thumb mt-2" src="" alt="" style="display:none;width:160px;height:110px;">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-gold" type="submit" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;"><?php echo $isEdit ? 'Save Changes' : 'Save Image'; ?></button>
            <a class="btn btn-outline-secondary" href="gallery.php">Cancel</a>
        </div>
    </form>
</div>
