<?php
require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $st = db()->prepare("SELECT * FROM users WHERE email=?");
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password_hash'])) {
        $_SESSION['admin_id'] = $u['id'];
        header('Location: /admin/index.php'); exit;
    }
    $error = 'Неверный логин или пароль';
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Вход в админку</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial;margin:0;background:#0f172a;color:#e2e8f0;display:flex;min-height:100vh;align-items:center;justify-content:center}
        .card{background:#111827;padding:24px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.4);width:360px}
        h1{font-size:20px;margin:0 0 16px}
        input,button{width:100%;padding:10px 12px;border-radius:10px;border:1px solid #374151;background:#0b1220;color:#e2e8f0}
        input{margin-bottom:12px}
        button{cursor:pointer;border:0;background:#2563eb}
        .error{background:#7f1d1d;border:1px solid #b91c1c;padding:8px 12px;border-radius:10px;margin-bottom:12px}
    </style></head><body>
<div class="card">
    <h1>BM Admin</h1>
    <?php if(!empty($error)): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post" autocomplete="off">
        <input name="email" type="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Пароль" required>
        <button type="submit">Войти</button>
    </form>
</div>
</body></html>
