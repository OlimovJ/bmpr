<?php
require __DIR__ . '/../bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

// только для авторизованных админов
if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']); exit;
}

try {
    // TinyMCE отправляет файл в поле "file"
    $path = save_image_upload('file', 'rte'); // /uploads/rte/...
    if (!$path) throw new RuntimeException('Upload failed');
    echo json_encode(['location' => $path], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
