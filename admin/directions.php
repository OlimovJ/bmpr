<?php include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$defaultLang = $cfg['default_lang'];

$q    = trim(isset($_GET['q']) ? $_GET['q'] : '');
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'order_asc'; // order_asc|order_desc|title_asc|title_desc|id_desc|id_asc
$page = max(1, (int)(isset($_GET['page']) ? $_GET['page'] : 1));
$pp   = min(100, max(5, (int)(isset($_GET['pp']) ? $_GET['pp'] : 15)));
$offset = ($page-1)*$pp;

/* --- вместо match() --- */
switch ($sort) {
    case 'order_desc': $ord = 'd.sort_order DESC, d.id DESC'; break;
    case 'title_asc':  $ord = 'dt.title ASC'; break;
    case 'title_desc': $ord = 'dt.title DESC'; break;
    case 'id_asc':     $ord = 'd.id ASC'; break;
    case 'id_desc':    $ord = 'd.id DESC'; break;
    default:           $ord = 'd.sort_order ASC, d.id DESC';
}

$where  = '1';
$params = array();

if ($q !== '') {
    $where .= " AND (d.slug LIKE ? OR dt.title LIKE ?)";
    $like = '%'.$q.'%';
    $params[] = $like; $params[] = $like;
}

/* количество */
$countSql = "SELECT COUNT(DISTINCT d.id) AS cnt
             FROM directions d
             LEFT JOIN direction_translations dt
               ON dt.direction_id=d.id AND dt.lang_code=?
             WHERE $where";
$stc = db()->prepare($countSql);
$stc->execute(array_merge(array($defaultLang), $params));
$total = (int)$stc->fetchColumn();

/* данные (GROUP BY не нужен, т.к. (direction_id,lang_code) уникальны) */
$sql = "SELECT d.*, dt.title
        FROM directions d
        LEFT JOIN direction_translations dt
          ON dt.direction_id=d.id AND dt.lang_code=?
        WHERE $where
        ORDER BY $ord
        LIMIT $pp OFFSET $offset";
$st = db()->prepare($sql);
$st->execute(array_merge(array($defaultLang), $params));
$rows = $st->fetchAll();

$pages = max(1, (int)ceil($total/$pp));

/* --- вместо стрелочной функции --- */
$qs = function($overrides = array()) use ($q,$sort,$pp) {
    return '?' . http_build_query(array_merge(array('q'=>$q,'sort'=>$sort,'pp'=>$pp), $overrides));
};
?>
<div class="card">
    <div style="display:flex;align-items:center;gap:10px;justify-content:space-between">
        <h2>Направления</h2>
        <a class="btn btn-primary" href="/admin/direction_edit.php">+ Добавить</a>
    </div>

    <form class="filters" method="get">
        <input type="text" name="q" placeholder="Поиск по slug/названию..." value="<?=htmlspecialchars($q)?>">
        <select name="sort">
            <option value="order_asc"  <?=$sort==='order_asc'?'selected':''?>>Порядок ↑</option>
            <option value="order_desc" <?=$sort==='order_desc'?'selected':''?>>Порядок ↓</option>
            <option value="title_asc"  <?=$sort==='title_asc'?'selected':''?>>Название A→Z</option>
            <option value="title_desc" <?=$sort==='title_desc'?'selected':''?>>Название Z→A</option>
            <option value="id_desc"    <?=$sort==='id_desc'?'selected':''?>>Новые сначала</option>
            <option value="id_asc"     <?=$sort==='id_asc'?'selected':''?>>Старые сначала</option>
        </select>
        <select name="pp">
            <?php foreach (array(10,15,20,30,50) as $n): ?>
                <option <?=$pp===$n?'selected':''?>><?=$n?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-gray">Применить</button>
    </form>

    <table class="table">
        <tr><th>ID</th><th>Slug</th><th>Название</th><th>Картинка</th><th>Порядок</th><th>Активно</th><th></th></tr>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?=$r['id']?></td>
                <td><?=htmlspecialchars($r['slug'])?></td>
                <td><?=htmlspecialchars($r['title'] ?? '')?></td>
                <td><?php if($r['image_path']): ?><img src="<?=$r['image_path']?>" alt="" style="height:40px"><?php endif; ?></td>
                <td><?=$r['sort_order']?></td>
                <td><?=$r['is_active']?'<span class="badge">Да</span>':'<span class="badge">Нет</span>'?></td>
                <td>
                    <a class="btn btn-gray" href="/admin/direction_edit.php?id=<?=$r['id']?>">Редактировать</a>
                    <a class="btn btn-gray" href="/admin/direction_delete.php?id=<?=$r['id']?>" onclick="return confirm('Удалить?')">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php for($p=1; $p<=$pages; $p++): ?>
            <?php if ($p===$page): ?>
                <span class="active"><?=$p?></span>
            <?php else: ?>
                <a href="<?=$qs(array('page'=>$p))?>"><?=$p?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</div>
</div></body></html>
