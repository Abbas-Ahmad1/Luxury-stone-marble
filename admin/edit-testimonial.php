<?php
/**
 * Admin — Edit Testimonial (Stage 4). Real reviews only.
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM testimonials WHERE id = :id');
$stmt->execute([':id' => $id]);
$testimonial = $stmt->fetch();
if (!$testimonial) {
    admin_flash('error', 'Testimonial not found.');
    redirect('testimonials.php');
}

$errors = [];
$values = [
    'id' => (string) $testimonial['id'],
    'customer_name' => (string) $testimonial['customer_name'],
    'image' => (string) ($testimonial['image'] ?? ''),
    'location' => (string) ($testimonial['location'] ?? ''),
    'review_ar' => (string) $testimonial['review_ar'],
    'review_en' => (string) $testimonial['review_en'],
    'rating' => $testimonial['rating'] !== null ? (string) $testimonial['rating'] : '',
    'status' => (string) $testimonial['status'],
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach (['customer_name', 'location', 'review_ar', 'review_en', 'rating', 'status'] as $k) {
            $values[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if (mb_strlen($values['location'], 'UTF-8') > 150) {
            $errors['location'] = 'Location must be 150 characters or fewer.';
        }
        if (mb_strlen($values['customer_name'], 'UTF-8') < 2 || mb_strlen($values['customer_name'], 'UTF-8') > 150) {
            $errors['customer_name'] = 'Customer name must be 2–150 characters.';
        }
        if (mb_strlen($values['review_en'], 'UTF-8') < 10) {
            $errors['review_en'] = 'English review must be at least 10 characters.';
        }
        if (mb_strlen($values['review_ar'], 'UTF-8') < 10) {
            $errors['review_ar'] = 'Arabic review must be at least 10 characters.';
        }
        if ($values['rating'] !== '' && !in_array($values['rating'], ['1', '2', '3', '4', '5'], true)) {
            $values['rating'] = '';
        }
        if (!in_array($values['status'], ['published', 'draft'], true)) {
            $values['status'] = 'draft';
        }

        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['image'] ?? [], 'testimonials', $values['image'] !== '' ? $values['image'] : null);
            if ($upload['error'] !== null) {
                $errors['image'] = $upload['error'];
            } else {
                $values['image'] = $upload['path'] ?? '';
            }
        }
        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'UPDATE testimonials SET customer_name = :name, image = :img, location = :loc,
                 review_ar = :ra, review_en = :re, rating = :rating, status = :st WHERE id = :id'
            );
            $stmt->execute([
                ':name' => $values['customer_name'],
                ':img' => $values['image'] !== '' ? $values['image'] : null,
                ':loc' => $values['location'] !== '' ? $values['location'] : null,
                ':ra' => $values['review_ar'], ':re' => $values['review_en'],
                ':rating' => $values['rating'] !== '' ? (int) $values['rating'] : null,
                ':st' => $values['status'], ':id' => $id,
            ]);
            admin_flash('success', 'Testimonial updated.');
            redirect('testimonials.php');
        }
    }
}

$adminPageTitle = 'Edit Testimonial';
$activeNav = 'testimonials';
$isEdit = true;
$formAction = 'edit-testimonial.php?id=' . $id;
$currentImage = $values['image'];
require __DIR__ . '/includes/admin-header.php';
require __DIR__ . '/includes/testimonial-form.php';
require __DIR__ . '/includes/admin-footer.php';
