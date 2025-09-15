<?php
function save_image_upload(string $field, string $subdir = ''): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Недопустимый тип файла (разрешены: JPG/PNG/WEBP)');
    }

    $ext = $allowed[$mime];
    $dir = __DIR__ . '/../uploads' . ($subdir ? '/'.$subdir : '');
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $dir . '/' . $name;

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) {
        throw new RuntimeException('Не удалось сохранить файл');
    }
    // возвращаем веб-путь
    return '/uploads' . ($subdir ? '/'.$subdir : '') . '/' . $name;
}
