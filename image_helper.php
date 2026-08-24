<?php
// Keep uploaded service images in one private-to-the-code path.
const SERVICE_UPLOAD_DIRECTORY = __DIR__ . '/../assets/images/uploads/';
const SERVICE_UPLOAD_URL = '../assets/images/uploads/';
const MAX_SERVICE_IMAGE_SIZE = 2097152;

function upload_service_image(array $file, string &$error_message): ?string
{
    if (!isset($file['error']) || is_array($file['error'])) {
        $error_message = 'The selected image upload is invalid.';
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_message = 'The image could not be uploaded. Please choose another file.';
        return null;
    }

    if ($file['size'] > MAX_SERVICE_IMAGE_SIZE) {
        $error_message = 'Please choose an image smaller than 2 MB.';
        return null;
    }

    $file_info = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $file_info->file($file['tmp_name']);
    $allowed_types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed_types[$mime_type])) {
        $error_message = 'Only JPEG, PNG, and WebP images are allowed.';
        return null;
    }

    if (!is_dir(SERVICE_UPLOAD_DIRECTORY) && !mkdir(SERVICE_UPLOAD_DIRECTORY, 0755, true)) {
        $error_message = 'The image folder is not available. Please contact the administrator.';
        return null;
    }

    $safe_filename = bin2hex(random_bytes(16)) . '.' . $allowed_types[$mime_type];
    $destination = SERVICE_UPLOAD_DIRECTORY . $safe_filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $error_message = 'The image could not be saved. Please try again.';
        return null;
    }

    return $safe_filename;
}

function delete_service_image(?string $filename): void
{
    if (!$filename || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
        return;
    }

    $image_path = SERVICE_UPLOAD_DIRECTORY . $filename;
    if (is_file($image_path)) {
        unlink($image_path);
    }
}
