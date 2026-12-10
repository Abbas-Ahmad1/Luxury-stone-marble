<?php
// Gallery lightbox — one shared Bootstrap modal, driven by assets/js/main.js.
// Images carry data-lightbox with their full URL and caption.
?>
<div class="modal fade" id="gallery-lightbox" tabindex="-1" aria-labelledby="gallery-lightbox-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content lightbox-content">
            <div class="modal-header">
                <h2 class="modal-title fs-6" id="gallery-lightbox-label"></h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="<?php echo e(t('common_close')); ?>"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="lightbox-image" src="" alt="" class="img-fluid">
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-gold" id="lightbox-prev">&laquo; <?php echo e(t('common_prev')); ?></button>
                <button type="button" class="btn btn-outline-gold" id="lightbox-next"><?php echo e(t('common_next')); ?> &raquo;</button>
            </div>
        </div>
    </div>
</div>
