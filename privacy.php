<?php
/**
 * Privacy Policy (Project Update Phase 12).
 * Bilingual, short and honest: the site only collects what the
 * quotation form asks for, never sells data, and stores quotes in MySQL.
 */

declare(strict_types=1);

require __DIR__ . '/includes/language.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = t('footer_privacy') . ' | ' . t('site_name');
$currentPage = basename(__FILE__);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="section">
        <div class="container" style="max-width: 820px;">
            <h1 class="section-title"><?php echo e(t('footer_privacy')); ?></h1>
            <?php if ($lang === 'ar'): ?>
            <p>نحترم خصوصيتك. هذه الصفحة توضح باختصار البيانات التي نجمعها وكيف نستخدمها.</p>
            <h2 class="h5 mt-4">البيانات التي نجمعها</h2>
            <p>عند إرسال نموذج طلب عرض سعر، نجمع الاسم الكامل ورقم الهاتف والمدينة والخدمة المختارة ووصف المشروع، وذلك فقط للرد على طلبك وتقديم عرض السعر.</p>
            <h2 class="h5 mt-4">كيف نستخدم البيانات</h2>
            <p>نستخدم بياناتك للتواصل معك بخصوص مشروعك فقط. لا نبيع بياناتك ولا نشاركها مع أي طرف ثالث لأغراض تسويقية.</p>
            <h2 class="h5 mt-4">تخزين البيانات</h2>
            <p>تُحفظ الطلبات بأمان في قاعدة بيانات الموقع، ولا يمكن الوصول إليها إلا من خلال لوحة تحكم الإدارة.</p>
            <h2 class="h5 mt-4">التواصل</h2>
            <p>للاستفسار عن بياناتك، تواصل معنا عبر واتساب أو الهاتف من أسفل الصفحة.</p>
            <?php else: ?>
            <p>We respect your privacy. This page briefly explains what data we collect and how we use it.</p>
            <h2 class="h5 mt-4">Data we collect</h2>
            <p>When you send a quotation request, we collect your full name, phone number, city, selected service and project description — only so we can reply and prepare your quote.</p>
            <h2 class="h5 mt-4">How we use it</h2>
            <p>We use your data only to contact you about your project. We do not sell your data or share it with any third party for marketing.</p>
            <h2 class="h5 mt-4">Storage</h2>
            <p>Requests are stored securely in the website database and are only accessible through the admin panel.</p>
            <h2 class="h5 mt-4">Contact</h2>
            <p>For any question about your data, contact us on WhatsApp or by phone using the links below.</p>
            <?php endif; ?>
            <p class="text-muted small mt-4">&copy; <?php echo date('Y'); ?> <?php echo e(t('site_name')); ?></p>
        </div>
    </section>
</main>
<?php
require __DIR__ . '/includes/whatsapp.php';
require __DIR__ . '/includes/footer.php';
