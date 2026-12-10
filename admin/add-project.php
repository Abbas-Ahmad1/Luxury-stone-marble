<?php
/**
 * Admin — Add Project (Stage 4).
 */

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/upload.php';
require_login();

$pdo = getPDO();
$errors = [];
$values = [
    'title_ar' => '', 'title_en' => '', 'description_ar' => '', 'description_en' => '',
    'location' => '', 'category' => '', 'completion_date' => '',
    'status' => 'draft', 'sort_order' => '0',
];
$categories = array_column(
    $pdo->query("SELECT DISTINCT category FROM projects WHERE category IS NOT NULL AND category <> '' ORDER BY category ASC")->fetchAll(),
    'category'
);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Security check failed. Please try again.';
    } else {
        foreach (array_keys($values) as $k) {
            $values[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if (mb_strlen($values['title_ar'], 'UTF-8') < 3 || mb_strlen($values['title_ar'], 'UTF-8') > 255) {
            $errors['title_ar'] = 'Arabic title must be 3–255 characters.';
        }
        if (mb_strlen($values['title_en'], 'UTF-8') < 3 || mb_strlen($values['title_en'], 'UTF-8') > 255) {
            $errors['title_en'] = 'English title must be 3–255 characters.';
        }
        if (mb_strlen($values['description_ar'], 'UTF-8') < 10) {
            $errors['description_ar'] = 'Arabic description must be at least 10 characters.';
        }
        if (mb_strlen($values['description_en'], 'UTF-8') < 10) {
            $errors['description_en'] = 'English description must be at least 10 characters.';
        }
        if (mb_strlen($values['location'], 'UTF-8') > 255) {
            $errors['location'] = 'Location must be 255 characters or fewer.';
        }
        if (mb_strlen($values['category'], 'UTF-8') > 100) {
            $errors['category'] = 'Category must be 100 characters or fewer.';
        }
        if ($values['completion_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $values['completion_date'])) {
            $errors['completion_date'] = 'Completion date must be a valid date.';
        }
        if (!in_array($values['status'], ['published', 'draft'], true)) {
            $values['status'] = 'draft';
        }
        if (!ctype_digit($values['sort_order'])) {
            $errors['sort_order'] = 'Sort order must be a whole number.';
        }

        $imagePath = null;
        if (empty($errors)) {
            $upload = admin_upload_image($_FILES['image'] ?? [], 'projects');
            if ($upload['error'] !== null) {
                $errors['image'] = $upload['error'];
            } else {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO projects (title_ar, title_en, description_ar, description_en, location, category, image, completion_date, status, sort_order)
                 VALUES (:ta, :te, :da, :de, :loc, :cat, :img, :cd, :st, :so)'
            );
            $stmt->execute([
                ':ta' => $values['title_ar'], ':te' => $values['title_en'],
                ':da' => $values['description_ar'], ':de' => $values['description_en'],
                ':loc' => $values['location'] !== '' ? $values['location'] : null,
                ':cat' => $values['category'] !== '' ? $values['category'] : null,
                ':img' => $imagePath,
                ':cd' => $values['completion_date'] !== '' ? $values['completion_date'] : null,
                ':st' => $values['status'], ':so' => (int) $values['sort_order'],
            ]);
            admin_flash('success', 'Project added.');
            redirect('projects.php');
        }
    }
}

$adminPageTitle = 'Add Project';
$activeNav = 'projects';
$isEdit = false;
$currentImage = '';
$formAction = 'add-project.php';
require __DIR__ . '/includes/admin-header.php';
require __DIR__ . '/includes/project-form.php';
require __DIR__ . '/includes/admin-footer.php';
