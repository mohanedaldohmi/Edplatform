<?php
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function secure_upload(array $file, array $allowedTypes = ['image/jpeg', 'image/png', 'image/webp']): array
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Upload error'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes, true)) {
        return [false, 'Invalid file type'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return [false, 'File too large'];
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('media_', true) . '.' . strtolower($ext);
    $destination = __DIR__ . '/../../public/assets/uploads/' . $name;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return [false, 'Cannot save file'];
    }

    return [true, $name];
}
