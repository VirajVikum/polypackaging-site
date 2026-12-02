<?php

declare(strict_types=1);

/**
 * Image upload helpers for the admin panel. Uploads are restricted to real
 * image files and are always written inside public/images.
 */

const MAX_UPLOAD_BYTES = 5 * 1024 * 1024;

/** @return array<string, mixed>|null */
function uploaded_file(array $file): ?array
{
    if (! isset($file['error']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (is_array($file['error'])) {
        return null;
    }

    return $file;
}

/**
 * Extract a single file entry from a keyed $_FILES structure such as
 * $_FILES['images']['name'][2].
 *
 * @param array<string, mixed> $files
 * @return array<string, mixed>|null
 */
function keyed_upload(array $files, string $key): ?array
{
    if (! isset($files['name'][$key])) {
        return null;
    }

    return [
        'name' => $files['name'][$key] ?? '',
        'type' => $files['type'][$key] ?? '',
        'tmp_name' => $files['tmp_name'][$key] ?? '',
        'error' => $files['error'][$key] ?? UPLOAD_ERR_NO_FILE,
        'size' => $files['size'][$key] ?? 0,
    ];
}

/**
 * Move an uploaded image into public/images/{directory} and return its URL.
 * The existing path is returned unchanged when no new file was uploaded.
 *
 * @param array<string, mixed>|null $file
 */
function handle_image_upload(?array $file, string $directory, ?string $existing = null): ?string
{
    $file = uploaded_file($file ?? []);
    if ($file === null) {
        return $existing;
    }

    if ((int) $file['error'] !== UPLOAD_ERR_OK) {
        flash('An image could not be uploaded.', 'error');

        return $existing;
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    if ($tmpName === '' || ! is_uploaded_file($tmpName)) {
        flash('An uploaded image could not be read.', 'error');

        return $existing;
    }

    if ((int) ($file['size'] ?? 0) > MAX_UPLOAD_BYTES) {
        flash('Images must be smaller than 5 MB.', 'error');

        return $existing;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($tmpName);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];
    if (! isset($extensions[$mime])) {
        flash('Only JPG, PNG, GIF and WebP images are allowed.', 'error');

        return $existing;
    }

    if (@getimagesize($tmpName) === false) {
        flash('The uploaded file is not a valid image.', 'error');

        return $existing;
    }

    $directory = preg_replace('/[^a-z0-9-]/i', '', $directory) ?: 'uploads';
    $targetDirectory = dirname(__DIR__) . '/public/images/' . $directory;
    if (! is_dir($targetDirectory) && ! mkdir($targetDirectory, 0755, true) && ! is_dir($targetDirectory)) {
        flash('The upload directory could not be created.', 'error');

        return $existing;
    }

    $original = basename((string) ($file['name'] ?? 'image'));
    $base = pathinfo($original, PATHINFO_FILENAME);
    $base = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $base) ?? 'image');
    $base = trim($base, '-');
    if ($base === '') {
        $base = 'image';
    }
    $filename = $base . '-' . bin2hex(random_bytes(6)) . '.' . $extensions[$mime];

    if (! move_uploaded_file($tmpName, $targetDirectory . '/' . $filename)) {
        flash('The uploaded image could not be saved.', 'error');

        return $existing;
    }

    return '/images/' . $directory . '/' . $filename;
}
