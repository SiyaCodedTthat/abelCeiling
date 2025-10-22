<?php
require_once __DIR__ . '/config.php';

function redirect(string $to): void {
    header('Location: ' . $to);
    exit;
}

function require_login(): void {
    if (!is_logged_in()) {
        session_flash_set('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function validate_email(string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function random_string(int $length = 32): string {
    return bin2hex(random_bytes((int)ceil($length / 2)));
}

function ensure_upload_dir(string $dir): void {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function move_uploaded_image(array $file, string $destinationDir, int $maxBytes, array $allowedMimeTypes): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null; // nothing uploaded
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload error: ' . (int)$file['error']);
    }

    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        throw new RuntimeException('Invalid file size.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, $allowedMimeTypes, true)) {
        throw new RuntimeException('Unsupported file type.');
    }

    $extension = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        default      => 'bin',
    };

    ensure_upload_dir($destinationDir);
    $basename = bin2hex(random_bytes(16)) . '.' . $extension;
    $target = rtrim($destinationDir, '/') . '/' . $basename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

    return $basename; // return filename only; store relative path by context
}
