<?php
// Floating WhatsApp + telephone buttons (bottom-right, fixed).
?>
<div class="floating-actions" role="group" aria-label="<?php echo e(t('footer_contact')); ?>">
    <a class="floating-btn floating-whatsapp" href="<?php echo e(contact_whatsapp()); ?>"
       target="_blank" rel="noopener" aria-label="WhatsApp"
       data-bs-toggle="tooltip" data-bs-placement="left" title="WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>
    <a class="floating-btn floating-phone" href="<?php echo e(contact_tel()); ?>"
       aria-label="<?php echo e(contact_phone()); ?>"
       data-bs-toggle="tooltip" data-bs-placement="left" title="<?php echo e(contact_phone()); ?>">
        <i class="fa-solid fa-phone" aria-hidden="true"></i>
    </a>
</div>
