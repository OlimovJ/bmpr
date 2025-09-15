<?php
require __DIR__ . '/bootstrap.php';
$email = 'admin@example.com';
$pass  = 'ChangeMe123!';
$hash = password_hash($pass, PASSWORD_DEFAULT);
db()->prepare("INSERT INTO users(email,password_hash) VALUES(?,?)")->execute([$email,$hash]);
echo "Admin created: $email / $pass\n";
