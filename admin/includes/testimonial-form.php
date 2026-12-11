<?php
/**
 * Shared testimonial form fields (Project Update Phase 7 + 9).
 * Used by add-testimonial.php and edit-testimonial.php.
 * Expects $values, $errors, $isEdit, $formAction, $currentImage (optional).
 * Uses the shared admin-forms.css classes — no duplicated form styles.
 */
?>
<?php if (!empty($errors['form'])): ?>
    <div class="form-error" role="alert"><?php echo e($errors['form']); ?></div>
<?php endif; ?>

<div class="admin-form-card">
    <p class="text-muted">Add only real customer reviews. Never invent a customer name or a review.</p>
    <form method="post" action="<?php echo e($formAction); ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?php echo (int) $values['id']; ?>">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6 form-group">
                <label class="form-label" for="customer_name">Customer name</label>
                <input class="form-control <?php echo isset($errors['customer_name']) ? 'is-invalid' : ''; ?>" type="text" id="customer_name" name="customer_name" value="<?php echo e($values['customer_name']); ?>" required maxlength="150">
                <?php if (isset($errors['customer_name'])): ?><div class="form-error"><?php echo e($errors['customer_name']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label" for="location">Customer location (optional)</label>
                <input class="form-control" type="text" id="location" name="location" value="<?php echo e($values['location'] ?? ''); ?>" maxlength="150" placeholder="e.g. Riyadh">
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label" for="image">Customer image (optional, JPG/PNG/WebP, max 2 MB)</label>
                <input class="form-control form-file" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#imagePreview">
                <?php if (!empty($currentImage)): ?>
                    <img id="imagePreview" class="image-preview mt-2" src="<?php echo e(admin_img($currentImage)); ?>" alt="Current customer photo">
                <?php else: ?>
                    <img id="imagePreview" class="image-preview mt-2" src="" alt="" style="display:none;">
                <?php endif; ?>
                <?php if (isset($errors['image'])): ?><div class="form-error"><?php echo e($errors['image']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-3 form-group">
                <label class="form-label" for="rating">Rating (1–5, optional)</label>
                <select class="form-select" id="rating" name="rating">
                    <option value="" <?php echo $values['rating'] === '' ? 'selected' : ''; ?>>No rating</option>
                    <?php for ($r = 1; $r <= 5; $r++): ?>
                        <option value="<?php echo $r; ?>" <?php echo $values['rating'] === (string) $r ? 'selected' : ''; ?>><?php echo $r; ?> star<?php echo $r > 1 ? 's' : ''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?php echo $values['status'] === 'draft' ? 'selected' : ''; ?>>Draft (hidden)</option>
                    <option value="published" <?php echo $values['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label" for="review_en">Review (English)</label>
                <textarea class="form-control form-textarea <?php echo isset($errors['review_en']) ? 'is-invalid' : ''; ?>" id="review_en" name="review_en" rows="4" required><?php echo e($values['review_en']); ?></textarea>
                <?php if (isset($errors['review_en'])): ?><div class="form-error"><?php echo e($errors['review_en']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label" for="review_ar">Review (Arabic)</label>
                <textarea class="form-control form-textarea <?php echo isset($errors['review_ar']) ? 'is-invalid' : ''; ?>" id="review_ar" name="review_ar" rows="4" dir="rtl" required><?php echo e($values['review_ar']); ?></textarea>
                <?php if (isset($errors['review_ar'])): ?><div class="form-error"><?php echo e($errors['review_ar']); ?></div><?php endif; ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary-admin" type="submit"><?php echo $isEdit ? 'Save Changes' : 'Save Testimonial'; ?></button>
            <a class="btn btn-secondary-admin" href="testimonials.php">Cancel</a>
        </div>
    </form>
</div>
