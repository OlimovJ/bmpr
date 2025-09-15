<?php
require __DIR__ . '/../bootstrap.php';
unset($_SESSION['admin_id']);
header('Location: /admin/login.php');
