<?php
/**
 * Terms and Conditions (Project Update Phase 12).
 * Bilingual, short summary of how quotations and services work.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = t('footer_terms') . ' | ' . t('site_name');
$currentPage = basename(__FILE__);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="section">
        <div class="container" style="max-width: 820px;">
            <h1 class="section-title"><?php echo e(t('footer_terms')); ?></h1>
            <?php if ($lang === 'ar'): ?>
            <p>باستخدامك هذا الموقع فأنت توافق على هذه الشروط.</p>
            <h2 class="h5 mt-4">طلبات عروض الأسعار</h2>
            <p>إرسال طلب عرض سعر لا يلزمك بأي شيء، والعرض النهائي يعتمد على معاينة المشروع والمواد المطلوبة.</p>
            <h2 class="h5 mt-4">الخدمات</h2>
            <p>نلتزم بتنفيذ الأعمال المتفق عليها بجودة واحترافية، وتُحدد الأسعار والمواعيد النهائية عند الاتفاق على المشروع.</p>
            <h2 class="h5 mt-4">المحتوى</h2>
            <p>جميع الصور والنصوص في هذا الموقع ملك للنشاط التجاري، ولا يجوز نسخها دون إذن.</p>
            <h2 class="h5 mt-4">التواصل</h2>
            <p>للاستفسار، تواصل معنا عبر واتساب أو الهاتف من أسفل الصفحة.</p>
            <?php else: ?>
            <p>By using this website you agree to these terms.</p>
            <h2 class="h5 mt-4">Quotation requests</h2>
            <p>Sending a quotation request does not commit you to anything. The final quote depends on inspecting the project and the materials required.</p>
            <h2 class="h5 mt-4">Services</h2>
            <p>We carry out the agreed work with quality and professionalism. Prices and deadlines are confirmed when the project is agreed.</p>
            <h2 class="h5 mt-4">Content</h2>
            <p>All images and text on this website belong to the business and may not be copied without permission.</p>
            <h2 class="h5 mt-4">Contact</h2>
            <p>For questions, contact us on WhatsApp or by phone using the links below.</p>
            <?php endif; ?>
            <p class="text-muted small mt-4">&copy; <?php echo date('Y'); ?> <?php echo e(t('site_name')); ?></p>
        </div>
    </section>
</main>
<?php
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
