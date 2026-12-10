<?php
// Site footer. Closes <body> and <html>; loads Bootstrap + site JS.
?>
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <p class="footer-brand">
                    <i class="fa-solid fa-gem" aria-hidden="true"></i>
                    <?php echo e(t('site_name')); ?>
                </p>
                <p><?php echo e(t('footer_about')); ?></p>
            </div>
            <div class="col-md-3">
                <h3><?php echo e(t('footer_links')); ?></h3>
                <ul class="footer-links">
                    <li><a href="index.php"><?php echo e(t('nav_home')); ?></a></li>
                    <li><a href="about.php"><?php echo e(t('nav_about')); ?></a></li>
                    <li><a href="services.php"><?php echo e(t('nav_services')); ?></a></li>
                    <li><a href="projects.php"><?php echo e(t('nav_projects')); ?></a></li>
                    <li><a href="gallery.php"><?php echo e(t('nav_gallery')); ?></a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3><?php echo e(t('footer_services')); ?></h3>
                <ul class="footer-links">
                    <li><a href="service-details.php?id=1"><?php echo e(t('service_tile')); ?></a></li>
                    <li><a href="service-details.php?id=2"><?php echo e(t('service_marble')); ?></a></li>
                    <li><a href="service-details.php?id=3"><?php echo e(t('service_stone')); ?></a></li>
                    <li><a href="service-details.php?id=4"><?php echo e(t('service_polishing')); ?></a></li>
                    <li><a href="service-details.php?id=5"><?php echo e(t('service_repair')); ?></a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h3><?php echo e(t('footer_contact')); ?></h3>
                <ul class="footer-links">
                    <li>
                        <a href="<?php echo e(contact_whatsapp()); ?>" target="_blank" rel="noopener">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(contact_tel()); ?>">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <span dir="ltr"><?php echo e(contact_phone()); ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo e(t('site_name')); ?>. <?php echo e(t('footer_rights')); ?></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
