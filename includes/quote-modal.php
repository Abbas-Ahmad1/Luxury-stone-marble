<?php
/**
 * Quotation modal — Stage 3: full working form.
 *
 * Posts to quote-submit.php. Works with JavaScript (AJAX, JSON reply)
 * and without it (normal POST, redirect + flash errors/success).
 * Client-side checks are UX only — the server validates everything.
 *
 * $quoteServiceId (optional, set by detail pages) pre-selects a service.
 * $quoteServices (optional) overrides the service list; otherwise it is
 * loaded from the database with the demo fallback from home-data.php.
 */
$quoteErrors = function_exists('quote_errors') ? quote_errors() : [];
$quoteOk = function_exists('quote_success') ? quote_success() : false;
$quoteServices = $quoteServices ?? get_home_data()['services'];
$quoteSelected = (int) ($quoteServiceId ?? (old('service_id', '') !== '' ? (int) old('service_id', '') : 0));
$quoteShow = !empty($quoteErrors) || $quoteOk || !empty($_GET['quote']);
?>
<div class="modal fade" id="quote-modal" tabindex="-1" aria-labelledby="quote-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content quote-card">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="quote-modal-label"><?php echo e(t('quote_title')); ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo e(t('quote_close')); ?>"></button>
            </div>
            <form id="quote-form" action="quote-submit.php" method="post" novalidate>
                <div class="modal-body">
                    <p class="text-muted"><?php echo e(t('quote_form_intro')); ?></p>

                    <div id="quote-alert" class="alert d-none" role="alert" aria-live="polite"></div>

                    <?php if ($quoteOk): ?>
                    <div class="alert alert-success" role="alert">
                        <strong><?php echo e(t('quote_success_title')); ?></strong><br>
                        <?php echo e(t('validation_success')); ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($quoteErrors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong><?php echo e(t('quote_error_title')); ?></strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($quoteErrors as $field => $message): ?>
                            <li><?php echo e($message); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <input type="hidden" name="form_started_at" value="<?php echo (int) time(); ?>">
                    <!-- Honeypot: must stay empty. Real users never see it. -->
                    <div class="visually-hidden" aria-hidden="true">
                        <label for="quote-website">Website</label>
                        <input type="text" id="quote-website" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="quote-grid">
                    <div class="mb-3">
                        <label class="form-label" for="quote-name"><?php echo e(t('form_name')); ?> *</label>
                        <input class="form-control <?php echo isset($quoteErrors['full_name']) ? 'is-invalid' : ''; ?>"
                               type="text" id="quote-name" name="full_name" required minlength="3" maxlength="100"
                               placeholder="<?php echo e(t('form_name_placeholder')); ?>"
                               value="<?php echo e(old('full_name')); ?>">
                        <?php if (isset($quoteErrors['full_name'])): ?>
                        <div class="invalid-feedback d-block"><?php echo e($quoteErrors['full_name']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="quote-phone"><?php echo e(t('form_phone')); ?> *</label>
                        <input class="form-control <?php echo isset($quoteErrors['phone']) ? 'is-invalid' : ''; ?>"
                               type="tel" id="quote-phone" name="phone" required minlength="9" maxlength="15"
                               placeholder="<?php echo e(t('form_phone_placeholder')); ?>" dir="ltr"
                               value="<?php echo e(old('phone')); ?>">
                        <?php if (isset($quoteErrors['phone'])): ?>
                        <div class="invalid-feedback d-block"><?php echo e($quoteErrors['phone']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="quote-city"><?php echo e(t('form_city')); ?> *</label>
                        <input class="form-control <?php echo isset($quoteErrors['city']) ? 'is-invalid' : ''; ?>"
                               type="text" id="quote-city" name="city" required minlength="2" maxlength="100"
                               placeholder="<?php echo e(t('form_city_placeholder')); ?>"
                               value="<?php echo e(old('city')); ?>">
                        <?php if (isset($quoteErrors['city'])): ?>
                        <div class="invalid-feedback d-block"><?php echo e($quoteErrors['city']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="quote-service"><?php echo e(t('form_service')); ?> *</label>
                        <select class="form-select <?php echo isset($quoteErrors['service_id']) ? 'is-invalid' : ''; ?>"
                                id="quote-service" name="service_id" required>
                            <option value=""><?php echo e(t('form_service_placeholder')); ?></option>
                            <?php foreach ($quoteServices as $svc): ?>
                            <option value="<?php echo (int) $svc['id']; ?>" <?php echo ((int) $svc['id'] === $quoteSelected) ? 'selected' : ''; ?>>
                                <?php echo e(loc_title($svc)); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($quoteErrors['service_id'])): ?>
                        <div class="invalid-feedback d-block"><?php echo e($quoteErrors['service_id']); ?></div>
                        <?php endif; ?>
                    </div>

                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="quote-details"><?php echo e(t('form_details')); ?> *</label>
                        <textarea class="form-control <?php echo isset($quoteErrors['project_details']) ? 'is-invalid' : ''; ?>"
                                  id="quote-details" name="project_details" rows="4" required minlength="10" maxlength="2000"
                                  placeholder="<?php echo e(t('form_details_placeholder')); ?>"><?php echo e(old('project_details')); ?></textarea>
                        <div class="form-text"><?php echo e(t('form_details_hint')); ?></div>
                        <?php if (isset($quoteErrors['project_details'])): ?>
                        <div class="invalid-feedback d-block"><?php echo e($quoteErrors['project_details']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(t('quote_close')); ?></button>
                    <button type="submit" class="btn btn-gold" id="quote-submit-btn">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> <?php echo e(t('form_submit')); ?>
                    </button>
                    <a class="btn btn-outline-dark" href="<?php echo e(BUSINESS_WHATSAPP); ?>" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> <?php echo e(t('quote_whatsapp')); ?>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
// Flash old input is consumed now that the form has rendered.
if (function_exists('quote_clear_old')) {
    quote_clear_old();
}
?>
<script>
// Auto-open the quote modal after a non-AJAX redirect with errors/success.
(function () {
    <?php if ($quoteShow): ?>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('quote-modal');
        if (modal && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    });
    <?php endif; ?>
})();
</script>
