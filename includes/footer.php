<?php
// Site footer. Closes <body> and <html>; loads Bootstrap + site JS.
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <p class="footer-brand">
                    <i class="fa-solid fa-gem" aria-hidden="true"></i>
                    <?php echo e(t('site_name')); ?>
                </p>
                <p><?php echo e(t('footer_about')); ?></p>
            </div>
            <div class="footer-col">
                <h3><?php echo e(t('footer_links')); ?></h3>
                <ul class="footer-links">
                    <li><a href="index.php"><?php echo e(t('nav_home')); ?></a></li>
                    <li><a href="about.php"><?php echo e(t('nav_about')); ?></a></li>
                    <li><a href="services.php"><?php echo e(t('nav_services')); ?></a></li>
                    <li><a href="projects.php"><?php echo e(t('nav_projects')); ?></a></li>
                    <li><a href="gallery.php"><?php echo e(t('nav_gallery')); ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3><?php echo e(t('footer_services')); ?></h3>
                <ul class="footer-links">
                    <li><a href="service-details.php?id=1"><?php echo e(t('service_tile')); ?></a></li>
                    <li><a href="service-details.php?id=2"><?php echo e(t('service_marble')); ?></a></li>
                    <li><a href="service-details.php?id=3"><?php echo e(t('service_stone')); ?></a></li>
                    <li><a href="service-details.php?id=4"><?php echo e(t('service_polishing')); ?></a></li>
                    <li><a href="service-details.php?id=5"><?php echo e(t('service_repair')); ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3><?php echo e(t('footer_contact')); ?></h3>
                <ul class="footer-links">
                    <li>
                        <a href="<?php echo e(contact_whatsapp()); ?>" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(contact_tel()); ?>">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <span dir="ltr"><?php echo e(contact_phone()); ?></span>
                        </a>
                    </li>
                    <?php $footerLocation = site_setting($lang === 'ar' ? 'location_ar' : 'location_en', ''); ?>
                    <?php if ($footerLocation !== ''): ?>
                    <li>
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <?php echo e($footerLocation); ?>
                    </li>
                    <?php endif; ?>
                    <?php foreach (['social_facebook' => 'fa-brands fa-facebook-f', 'social_instagram' => 'fa-brands fa-instagram', 'social_x' => 'fa-brands fa-x-twitter', 'social_linkedin' => 'fa-brands fa-linkedin-in'] as $sKey => $sIcon): ?>
                        <?php $sUrl = site_setting($sKey, ''); ?>
                        <?php if ($sUrl !== ''): ?>
                        <li><a href="<?php echo e($sUrl); ?>" target="_blank" rel="noopener noreferrer"><i class="<?php echo e($sIcon); ?>" aria-hidden="true"></i> <?php echo e(ucfirst(str_replace('social_', '', $sKey))); ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2027 <?php echo e(t('site_name')); ?>. <?php echo e(t('footer_rights')); ?>
                <a href="privacy.php"><?php echo e(t('footer_privacy')); ?></a> &middot;
                <a href="terms.php"><?php echo e(t('footer_terms')); ?></a>
            </p>
            <p>Design and developed by <a href="https://wa.me/923070070074" target="_blank" rel="noopener noreferrer">Abbas Ahmad</a></p>
        </div>
    </div>
</footer>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
