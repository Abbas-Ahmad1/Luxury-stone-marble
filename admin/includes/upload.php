<?php
/**
 * Secure image upload helper (Stage 4, shared by all admin CRUD pages).
 *
 * - Allowed types only: JPEG, PNG, WebP — verified with finfo (real MIME),
 *   not the client-supplied extension.
 * - Max file size: 2 MB.
 * - Random filename (32 hex chars) — the original filename is never used,
 *   so no executable or path-traversal name can reach the disk.
 * - Stored under uploads/<subdir>/ (services, projects, gallery, logo, testimonials).
 * - On replace, the old file is deleted only if it really lives inside
 *   the uploads directory.
 */

declare(strict_types=1);

define('ADMIN_UPLOAD_MAX_BYTES', 2 * 1024 * 1024); // 2 MB

/** @return array{path: string|null, error: string|null} */
function admin_upload_image(array $file, string $subdir, ?string $oldPath = null): array
{
    $allowedSubdirs = ['services', 'projects', 'gallery', 'logo', 'testimonials', 'hero', 'about'];
    if (!in_array($subdir, $allowedSubdirs, true)) {
        return ['path' => null, 'error' => 'Invalid upload folder.'];
    }

    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        // No file was chosen — keep the existing image (if any).
        return ['path' => $oldPath, 'error' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Upload failed. Please try again.'];
    }
    if (($file['size'] ?? 0) > ADMIN_UPLOAD_MAX_BYTES) {
        return ['path' => null, 'error' => 'Image must be 2 MB or smaller.'];
    }

    $tmp = $file['tmp_name'] ?? '';
    if (!is_string($tmp) || !is_uploaded_file($tmp)) {
        return ['path' => null, 'error' => 'Invalid upload.'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $tmp) : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($mimeToExt[$mime])) {
        return ['path' => null, 'error' => 'Only JPG, PNG or WebP images are allowed.'];
    }

    $targetDir = __DIR__ . '/../../uploads/' . $subdir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        return ['path' => null, 'error' => 'Upload folder is not writable.'];
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $mimeToExt[$mime];
    $target = $targetDir . '/' . $filename;
    if (!move_uploaded_file($tmp, $target)) {
        return ['path' => null, 'error' => 'Could not save the uploaded image.'];
    }

    // Replace: delete the previous file (only if it is inside uploads/).
    if ($oldPath !== null && $oldPath !== '') {
        admin_delete_upload($oldPath);
    }

    return ['path' => 'uploads/' . $subdir . '/' . $filename, 'error' => null];
}

/** Delete an uploaded file, only when it really lives under uploads/. */
function admin_delete_upload(string $path): void
{
    if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return;
    }
    $uploadsRoot = realpath(__DIR__ . '/../../uploads');
    $full = realpath(__DIR__ . '/../../' . ltrim($path, '/'));
    if ($uploadsRoot === false || $full === false) {
        return;
    }
    if (str_starts_with($full, $uploadsRoot . DIRECTORY_SEPARATOR) && is_file($full)) {
        @unlink($full);
    }
}
