<?php
require __DIR__ . '/_layout.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    db()->prepare("DELETE FROM directions WHERE id=?")->execute([$id]);
}
header('Location: /admin/directions.php');
