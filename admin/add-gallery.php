<?php
/**
 * Admin — Add Gallery Image (Stage 4).
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();
$errors = [];
$values = ['caption_ar' => '', 'caption_en' => '', 'category' => 'facade', 'status' => 'draft', 'sort_order' => '0'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach (array_keys($values) as $k) {
            $values[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if (!in_array($values['category'], ['facade', 'flooring', 'staircase', 'installation'], true)) {
            $values['category'] = 'facade';
        }
        if (!in_array($values['status'], ['published', 'draft'], true)) {
            $values['status'] = 'draft';
        }
        if (!ctype_digit($values['sort_order'])) {
            $errors['sort_order'] = 'Sort order must be a whole number.';
        }
        if (mb_strlen($values['caption_ar'], 'UTF-8') > 255 || mb_strlen($values['caption_en'], 'UTF-8') > 255) {
            $errors['form'] = 'Captions must be 255 characters or fewer.';
        }

        $upload = admin_upload_image($_FILES['image'] ?? [], 'gallery');
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        } elseif ($upload['path'] === null) {
            $errors['image'] = 'Please choose an image to upload.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO gallery (image, caption_ar, caption_en, category, sort_order, status)
                 VALUES (:img, :ca, :ce, :cat, :so, :st)'
            );
            $stmt->execute([
                ':img' => $upload['path'],
                ':ca' => $values['caption_ar'] !== '' ? $values['caption_ar'] : null,
                ':ce' => $values['caption_en'] !== '' ? $values['caption_en'] : null,
                ':cat' => $values['category'], ':so' => (int) $values['sort_order'], ':st' => $values['status'],
            ]);
            admin_flash('success', 'Gallery image added.');
            redirect('gallery.php');
        }
    }
}

$adminPageTitle = 'Add Gallery Image';
$activeNav = 'gallery';
$isEdit = false;
$currentImage = '';
$formAction = 'add-gallery.php';
require __DIR__ . '/includes/admin-header.php';
require __DIR__ . '/includes/gallery-form.php';
require __DIR__ . '/includes/admin-footer.php';
