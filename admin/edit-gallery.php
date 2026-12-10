<?php
/**
 * Admin — Edit Gallery Image (Stage 4).
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = :id');
$stmt->execute([':id' => $id]);
$image = $stmt->fetch();
if (!$image) {
    admin_flash('error', 'Gallery image not found.');
    redirect('gallery.php');
}

$errors = [];
$values = [
    'id' => (string) $image['id'],
    'caption_ar' => (string) ($image['caption_ar'] ?? ''),
    'caption_en' => (string) ($image['caption_en'] ?? ''),
    'category' => (string) ($image['category'] ?? 'facade'),
    'status' => (string) $image['status'],
    'sort_order' => (string) $image['sort_order'],
];
$currentImage = (string) $image['image'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach (['caption_ar', 'caption_en', 'category', 'status', 'sort_order'] as $k) {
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

        $imagePath = $image['image'];
        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['image'] ?? [], 'gallery', (string) $image['image']);
            if ($upload['error'] !== null) {
                $errors['image'] = $upload['error'];
            } else {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'UPDATE gallery SET image = :img, caption_ar = :ca, caption_en = :ce,
                 category = :cat, sort_order = :so, status = :st WHERE id = :id'
            );
            $stmt->execute([
                ':img' => $imagePath,
                ':ca' => $values['caption_ar'] !== '' ? $values['caption_ar'] : null,
                ':ce' => $values['caption_en'] !== '' ? $values['caption_en'] : null,
                ':cat' => $values['category'], ':so' => (int) $values['sort_order'], ':st' => $values['status'],
                ':id' => $id,
            ]);
            admin_flash('success', 'Gallery image updated.');
            redirect('gallery.php');
        }
    }
}

$adminPageTitle = 'Edit Gallery Image';
$activeNav = 'gallery';
$isEdit = true;
$formAction = 'edit-gallery.php?id=' . $id;
require __DIR__ . '/includes/admin-header.php';
require __DIR__ . '/includes/gallery-form.php';
require __DIR__ . '/includes/admin-footer.php';
