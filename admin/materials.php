<?php include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$defaultLang = $cfg['default_lang'];

$q    = trim(isset($_GET['q']) ? $_GET['q'] : '');
$dir  = (int)(isset($_GET['dir']) ? $_GET['dir'] : 0);
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'date_desc'; // date_desc|date_asc|title_asc|title_desc|active_desc|active_asc
$page = max(1, (int)(isset($_GET['page']) ? $_GET['page'] : 1));
$pp   = min(100, max(5, (int)(isset($_GET['pp']) ? $_GET['pp'] : 15)));
$offset = ($page-1)*$pp;

/* --- вместо match() --- */
switch ($sort) {
    case 'date_asc':    $ord = 'm.publish_at ASC'; break;
    case 'title_asc':   $ord = 'mt.title ASC'; break;
    case 'title_desc':  $ord = 'mt.title DESC'; break;
    case 'active_asc':  $ord = 'm.is_active ASC, m.publish_at DESC'; break;
    case 'active_desc': $ord = 'm.is_active DESC, m.publish_at DESC'; break;
    default:            $ord = 'm.publish_at DESC';
}

$where  = '1';
$params = array();

if ($dir) { $where .= ' AND m.direction_id=?'; $params[] = $dir; }
if ($q !== '') {
    $where .= ' AND (m.slug LIKE ? OR mt.title LIKE ? OR mt.summary LIKE ?)';
    $like = '%'.$q.'%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}

$stDirs = db()->prepare("
    SELECT d.id, COALESCE(dt.title, d.slug) AS title
    FROM directions d
    LEFT JOIN direction_translations dt
           ON dt.direction_id = d.id AND dt.lang_code = ?
    ORDER BY d.sort_order, d.id
");
$stDirs->execute([$defaultLang]);
$dirs = $stDirs->fetchAll();

$countSql = "SELECT COUNT(DISTINCT m.id)
             FROM materials m
             LEFT JOIN material_translations mt ON mt.material_id=m.id AND mt.lang_code=?
             WHERE $where";
$stc = db()->prepare($countSql);
/* --- вместо [ $defaultLang, ...$params ] --- */
$stc->execute(array_merge(array($defaultLang), $params));
$total = (int)$stc->fetchColumn();

$sql = "SELECT m.*,
               COALESCE(dtt.title, d.slug) AS dir_title,
               mt.title
        FROM materials m
        JOIN directions d ON d.id = m.direction_id
        LEFT JOIN direction_translations dtt
               ON dtt.direction_id = d.id AND dtt.lang_code = ?
        LEFT JOIN material_translations mt
               ON mt.material_id = m.id AND mt.lang_code = ?
        WHERE $where
        GROUP BY m.id
        ORDER BY $ord
        LIMIT $pp OFFSET $offset";
$st = db()->prepare($sql);
$st->execute(array_merge(array($defaultLang, $defaultLang), $params));
$rows = $st->fetchAll();

$pages = max(1, (int)ceil($total/$pp));
/* --- вместо стрелочной функции fn() --- */
$qs = function($overrides = array()) use ($q,$dir,$sort,$pp) {
    return '?' . http_build_query(array_merge(array(
            'q'=>$q,'dir'=>$dir,'sort'=>$sort,'pp'=>$pp
        ), $overrides));
};
?>
<div class="card">
    <div style="display:flex;align-items:center;gap:10px;justify-content:space-between">
        <h2>Материалы</h2>
        <a class="btn btn-primary" href="/admin/material_edit.php">+ Добавить</a>
    </div>

    <form class="filters" method="get">
        <input type="text" name="q" placeholder="Поиск по названию/анонсу..." value="<?=htmlspecialchars($q)?>">
        <select name="dir">
            <option value="0">Все направления</option>
            <?php foreach($dirs as $d): ?>
                <option value="<?=$d['id']?>" <?=$dir===$d['id']?'selected':''?>>
                    <?=htmlspecialchars($d['title'])?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="sort">
            <option value="date_desc"  <?=$sort==='date_desc'?'selected':''?>>Новые сначала</option>
            <option value="date_asc"   <?=$sort==='date_asc'?'selected':''?>>Старые сначала</option>
            <option value="title_asc"  <?=$sort==='title_asc'?'selected':''?>>Название A→Z</option>
            <option value="title_desc" <?=$sort==='title_desc'?'selected':''?>>Название Z→A</option>
            <option value="active_desc"<?=$sort==='active_desc'?'selected':''?>>Активные ↑</option>
            <option value="active_asc" <?=$sort==='active_asc'?'selected':''?>>Активные ↓</option>
        </select>
        <select name="pp">
            <?php foreach(array(10,15,20,30,50) as $n): ?>
                <option <?=$pp===$n?'selected':''?>><?=$n?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-gray">Применить</button>
    </form>

    <table class="table">
        <tr><th>ID</th><th>Направление</th><th>Название</th><th>Обложка</th><th>Опубл.</th><th>Активно</th><th></th></tr>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?=$r['id']?></td>
                <td><?=htmlspecialchars($r['dir_title'])?></td>
<!--                <td>--><?//=htmlspecialchars($r['slug'])?><!--</td>-->
                <td><?=htmlspecialchars(isset($r['title']) ? $r['title'] : '')?></td>
                <td><?php if($r['cover_image']): ?><img src="<?=$r['cover_image']?>" style="height:40px"><?php endif;?></td>
                <td><?=date('d.m.Y H:i', strtotime($r['publish_at']))?></td>
                <td><?=$r['is_active']?'<span class="badge">Да</span>':'<span class="badge">Нет</span>'?></td>
                <td>
                    <a class="btn btn-gray" href="/admin/material_edit.php?id=<?=$r['id']?>">Редактировать</a>
                    <a class="btn btn-gray" href="/admin/material_delete.php?id=<?=$r['id']?>" onclick="return confirm('Удалить?')">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php for($p=1;$p<=$pages;$p++): ?>
            <?php if($p===$page): ?>
                <span class="active"><?=$p?></span>
            <?php else: ?>
                <a href="<?=$qs(array('page'=>$p))?>"><?=$p?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</div>
</div></body></html>
