<?php
// admin/translation_edit.php
session_start();
require __DIR__.'/../bootstrap.php';
$cfg = require __DIR__.'/../config.php';
$allowedLangs = $cfg['allowed_langs'];

$grp = trim($_GET['group'] ?? ($_POST['group'] ?? 'site'));
$key = trim($_GET['key']   ?? ($_POST['key']   ?? ''));

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grp = trim($_POST['group'] ?? 'site');
    $key = trim($_POST['key'] ?? '');

    try {
        if ($key === '') throw new Exception('Ключ не может быть пустым');
        db()->beginTransaction();

        // upsert для каждого языка
        $ins = db()->prepare("INSERT INTO ui_translations(`group`,`key`,`lang_code`,`value`)
                              VALUES(?,?,?,?)
                              ON DUPLICATE KEY UPDATE value=VALUES(value)");
        foreach ($allowedLangs as $lc) {
            $val = (string)($_POST["val_$lc"] ?? '');
            $ins->execute([$grp, $key, $lc, $val]);
        }

        db()->commit();
        if (!headers_sent()) header('Location: /admin/translations.php?msg=saved'); else {
            echo '<meta http-equiv="refresh" content="0;url=/admin/translations.php?msg=saved">';
            echo '<script>location="/admin/translations.php?msg=saved"</script>';
        }
        exit;
    } catch (Throwable $e) {
        db()->rollBack();
        $error = $e->getMessage();
    }
}

// загрузка текущих значений
$vals = array_fill_keys($allowedLangs, '');
if ($key !== '') {
    $st = db()->prepare("SELECT lang_code, value FROM ui_translations WHERE `group`=? AND `key`=?");
    $st->execute([$grp, $key]);
    foreach ($st->fetchAll(PDO::FETCH_KEY_PAIR) as $lc=>$val) {
        $vals[$lc] = $val;
    }
}

include __DIR__.'/_layout.php';
?>
<div class="card">
  <h2><?=$key?'Редактирование ключа':'Добавление ключа'?></h2>
  <?php if($error): ?><div class="badge" style="background:#7f1d1d"><?=htmlspecialchars($error)?></div><?php endif; ?>

  <form method="post" class="grid">
    <div class="grid-2">
      <div>
        <label>Группа</label>
        <input name="group" required value="<?=htmlspecialchars($grp)?>">
      </div>
      <div>
        <label>Ключ</label>
        <input name="key" required value="<?=htmlspecialchars($key)?>" <?=$key?'readonly':''?>>
      </div>
    </div>

    <?php foreach($allowedLangs as $lc): ?>
      <label>Значение (<?=strtoupper($lc)?>)</label>
      <textarea name="val_<?=$lc?>" rows="3"><?=htmlspecialchars($vals[$lc] ?? '')?></textarea>
    <?php endforeach; ?>

    <div>
      <button class="btn btn-primary" type="submit">Сохранить</button>
      <a class="btn btn-gray" href="/admin/translations.php">Отмена</a>
    </div>
  </form>
</div>
</div></body></html>
