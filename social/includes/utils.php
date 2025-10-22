<?php

function get_config(): array {
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $base = require __DIR__ . '/config.php';
    $localPath = __DIR__ . '/config.local.php';
    if (file_exists($localPath)) {
        $local = require $localPath;
        $config = array_replace_recursive($base, $local);
    } else {
        $config = $base;
    }
    return $config;
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void {
    if (!headers_sent()) {
        header('Location: ' . $path);
        exit;
    }
    echo '<script>window.location.href=' . json_encode($path) . ';</script>';
    exit;
}

function json_response($data, int $status = 200): void {
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json');
    }
    echo json_encode($data);
    exit;
}

function random_token(int $lengthBytes = 32): string {
    return bin2hex(random_bytes($lengthBytes));
}

function save_uploaded_image(array $file, string $targetDir, array $allowedTypes, int $maxBytes): array {
    if (!isset($file['error']) || is_array($file['error'])) {
        return [false, 'Invalid upload parameters'];
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return [false, 'No file uploaded'];
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return [false, 'File too large'];
        default:
            return [false, 'Upload error'];
    }

    if ($file['size'] > $maxBytes) {
        return [false, 'File exceeds size limit'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowedTypes, true)) {
        return [false, 'Unsupported file type'];
    }

    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        default => 'bin',
    };

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = sprintf('%s_%s.%s', date('YmdHis'), bin2hex(random_bytes(8)), $ext);
    $destination = rtrim($targetDir, '/').'/'.$filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return [false, 'Failed to save file'];
    }

    return [true, $filename];
}

function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }
}
