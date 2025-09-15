<?php
// admin/translations.php
session_start();
require __DIR__.'/../bootstrap.php'; // если у вас общий loader
$cfg = require __DIR__.'/../config.php';
$allowedLangs = $cfg['allowed_langs'];
$defaultLang  = $cfg['default_lang'] ?? 'uz';

// --- удаление (POST) ---
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete'])) {
    $group = trim($_POST['group'] ?? 'site');
    $key   = trim($_POST['key'] ?? '');
    if ($key !== '') {
        $st = db()->prepare("DELETE FROM ui_translations WHERE `group`=? AND `key`=?");
        $st->execute([$group, $key]);
    }
    if (!headers_sent()) header('Location: /admin/translations.php'); else {
        echo '<meta http-equiv="refresh" content="0;url=/admin/translations.php">'; echo '<script>location="/admin/translations.php"</script>';
    }
    exit;
}

include __DIR__.'/_layout.php';

// --- фильтры ---
$q     = trim($_GET['q'] ?? '');
$grp   = trim($_GET['group'] ?? '');
$page  = max(1, (int)($_GET['page'] ?? 1));
$pp    = min(100, max(10, (int)($_GET['pp'] ?? 20)));
$offset = ($page-1)*$pp;

$where = '1'; $params = [];
if ($grp !== '') { $where .= ' AND t.`group`=?'; $params[] = $grp; }
if ($q !== '') { $where .= ' AND (t.`key` LIKE ? OR t.`value` LIKE ?)'; $params[]='%'.$q.'%'; $params[]='%'.$q.'%'; }

// собрать список групп
$groups = db()->query("SELECT DISTINCT `group` FROM ui_translations ORDER BY `group`")->fetchAll(PDO::FETCH_COLUMN);

// динамический SELECT по всем языкам
$cols = [];
foreach ($allowedLangs as $lc) {
    $cols[] = "MAX(CASE WHEN t.lang_code='$lc' THEN t.value END) AS v_$lc";
}
$cols = implode(",\n               ", $cols);

// подсчёт
$stc = db()->prepare("SELECT COUNT(*) FROM (SELECT 1 FROM ui_translations t WHERE $where GROUP BY t.`group`, t.`key`) x");
$stc->execute($params);
$total = (int)$stc->fetchColumn();
$pages = max(1, (int)ceil($total/$pp));

// данные
$sql = "SELECT t.`group`, t.`key`,
               $cols
        FROM ui_translations t
        WHERE $where
        GROUP BY t.`group`, t.`key`
        ORDER BY t.`group`, t.`key`
        LIMIT $pp OFFSET $offset";
$st = db()->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px">
    <h2>Переводы</h2>
    <a class="btn btn-primary" href="/admin/translation_edit.php">+ Добавить ключ</a>
  </div>

  <form class="filters" method="get">
    <input type="text" name="q" value="<?=htmlspecialchars($q)?>" placeholder="Поиск по ключу/значению">
    <select name="group">
      <option value="">Все группы</option>
      <?php foreach($groups as $g): ?>
        <option value="<?=$g?>" <?=$grp===$g?'selected':''?>><?=$g?></option>
      <?php endforeach; ?>
    </select>
    <select name="pp">
      <?php foreach([10,20,30,50,100] as $n): ?>
        <option value="<?=$n?>" <?=$pp===$n?'selected':''?>><?=$n?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-gray">Применить</button>
  </form>

  <table class="table">
    <tr>
      <th>Группа</th>
      <th>Ключ</th>
      <?php foreach($allowedLangs as $lc): ?>
        <th><?=strtoupper($lc)?></th>
      <?php endforeach; ?>
      <th></th>
    </tr>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=htmlspecialchars($r['group'])?></td>
        <td><?=htmlspecialchars($r['key'])?></td>
        <?php foreach($allowedLangs as $lc): ?>
          <td><?=htmlspecialchars($r['v_'.$lc] ?? '')?></td>
        <?php endforeach; ?>
        <td style="white-space:nowrap">
          <a class="btn btn-gray" href="/admin/translation_edit.php?group=<?=urlencode($r['group'])?>&key=<?=urlencode($r['key'])?>">Редактировать</a>
          <form method="post" style="display:inline" onsubmit="return confirm('Удалить ключ?')">
            <input type="hidden" name="group" value="<?=htmlspecialchars($r['group'])?>">
            <input type="hidden" name="key" value="<?=htmlspecialchars($r['key'])?>">
            <button class="btn btn-gray" name="delete" value="1">Удалить</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <div class="pagination">
    <?php for($p=1;$p<=$pages;$p++): ?>
      <?php if($p===$page): ?><span class="active"><?=$p?></span>
      <?php else: ?><a href="?<?=http_build_query(['q'=>$q,'group'=>$grp,'pp'=>$pp,'page'=>$p])?>"><?=$p?></a>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
</div>
</div></body></html>
