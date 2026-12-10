<?php
/**
 * Shared project form fields (Stage 4).
 * Used by add-project.php and edit-project.php.
 * Expects $values, $errors, $isEdit, $currentImage, $categories, $formAction.
 */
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
                <label class="form-label" for="location">Location</label>
                <input class="form-control" type="text" id="location" name="location" value="<?php echo e($values['location']); ?>" placeholder="e.g. Riyadh">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="category">Category</label>
                <input class="form-control" type="text" id="category" name="category" value="<?php echo e($values['category']); ?>" list="projectCategories" placeholder="e.g. Villa">
                <datalist id="projectCategories">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo e($c); ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="completion_date">Completion date</label>
                <input class="form-control <?php echo isset($errors['completion_date']) ? 'is-invalid' : ''; ?>" type="date" id="completion_date" name="completion_date" value="<?php echo e($values['completion_date']); ?>">
                <?php if (isset($errors['completion_date'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['completion_date']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="image">Image (JPG, PNG or WebP, max 2 MB)</label>
                <?php if ($isEdit && !empty($currentImage)): ?>
                    <div class="mb-2"><img class="admin-thumb" style="width:160px;height:110px;" src="<?php echo e(admin_img($currentImage)); ?>" alt="Current image"></div>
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
            <button class="btn btn-gold" type="submit" style="background:#c6a15b;border-color:#c6a15b;color:#202020;font-weight:600;"><?php echo $isEdit ? 'Save Changes' : 'Save Project'; ?></button>
            <a class="btn btn-outline-secondary" href="projects.php">Cancel</a>
        </div>
    </form>
</div>
