<?php include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$defaultLang = $cfg['default_lang'];

$q    = trim(isset($_GET['q']) ? $_GET['q'] : '');
$page = max(1, (int)(isset($_GET['page']) ? $_GET['page'] : 1));
$pp   = 20; $offset = ($page-1)*$pp;

$where = '1'; $params = array();
if ($q !== '') { $where .= " AND (p.slug LIKE ? OR pt.title LIKE ?)"; $like='%'.$q.'%'; $params[]=$like; $params[]=$like; }

$countSql = "SELECT COUNT(*) FROM pages p
             LEFT JOIN page_translations pt ON pt.page_id=p.id AND pt.lang_code=?
             WHERE $where";
$stc = db()->prepare($countSql);
$stc->execute(array_merge(array($defaultLang), $params));
$total = (int)$stc->fetchColumn();
$pagesCnt = max(1,(int)ceil($total/$pp));

$sql = "SELECT p.*, pt.title
        FROM pages p
        LEFT JOIN page_translations pt ON pt.page_id=p.id AND pt.lang_code=?
        WHERE $where
        ORDER BY p.id ASC
        LIMIT $pp OFFSET $offset";
$st = db()->prepare($sql);
$st->execute(array_merge(array($defaultLang), $params));
$rows = $st->fetchAll();
?>
<div class="card">
    <div style="display:flex;align-items:center;gap:10px;justify-content:space-between">
        <h2>Страницы</h2>
        <a class="btn btn-primary" href="/admin/page_edit.php">+ Создать</a>
    </div>

    <form class="filters" method="get">
        <input type="text" name="q" placeholder="Поиск по slug/названию..." value="<?=htmlspecialchars($q)?>">
        <button class="btn btn-gray">Найти</button>
    </form>

    <table class="table">
        <tr><th>ID</th><th>Slug</th><th>Название</th><th>E-mail для формы</th><th>Активно</th><th></th></tr>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?=$r['id']?></td>
                <td><?=htmlspecialchars($r['slug'])?></td>
                <td><?=htmlspecialchars(isset($r['title'])?$r['title']:'')?></td>
                <td><?=htmlspecialchars($r['recipient_email'])?></td>
                <td><?=$r['is_active']?'<span class="badge">Да</span>':'<span class="badge">Нет</span>'?></td>
                <td>
                    <a class="btn btn-gray" href="/admin/page_edit.php?id=<?=$r['id']?>">Редактировать</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php for($p=1;$p<=$pagesCnt;$p++): ?>
            <?php if($p===$page): ?><span class="active"><?=$p?></span>
            <?php else: ?><a href="?<?=http_build_query(array('q'=>$q,'page'=>$p))?>"><?=$p?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</div>
</div></body></html>
