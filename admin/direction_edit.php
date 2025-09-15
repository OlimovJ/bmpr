<?php
include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$allowedLangs = $cfg['allowed_langs'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$direction = ['id'=>0,'slug'=>'','image_path'=>null,'sort_order'=>100,'is_active'=>1];
$tr = []; // lang=>['title'=>..,'description'=>..]

if ($id) {
    $st = db()->prepare("SELECT * FROM directions WHERE id=?");
    $st->execute([$id]);
    $direction = $st->fetch() ?: $direction;
    $st = db()->prepare("SELECT * FROM direction_translations WHERE direction_id=?");
    $st->execute([$id]);
    foreach($st->fetchAll() as $row) $tr[$row['lang_code']] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug   = trim((string)($_POST['slug'] ?? ''));
    $sort   = (int)($_POST['sort_order'] ?? 100);
    $active = !empty($_POST['is_active']) ? 1 : 0;

    try {
        db()->beginTransaction();

        // Текущая картинка при редактировании
        $imgPath = null;
        if ($id) {
            $st = db()->prepare("SELECT image_path FROM directions WHERE id=?");
            $st->execute([$id]);
            $imgPath = $st->fetchColumn() ?: null;
        }
        // Новая картинка (если загружена)
        if (!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
            $imgPath = save_image_upload('image', 'directions');
        }

        // Upsert в directions
        if ($id) {
            db()->prepare(
                "UPDATE directions
                 SET slug=?, image_path=?, sort_order=?, is_active=?, updated_at=NOW()
                 WHERE id=?"
            )->execute([$slug,$imgPath,$sort,$active,$id]);
        } else {
            db()->prepare(
                "INSERT INTO directions(slug,image_path,sort_order,is_active,created_at,updated_at)
                 VALUES(?,?,?,?,NOW(),NOW())"
            )->execute([$slug,$imgPath,$sort,$active]);
            $id = (int)db()->lastInsertId();
        }

        // Переводы
        $sel = db()->prepare("SELECT 1 FROM direction_translations WHERE direction_id=? AND lang_code=?");
        $upd = db()->prepare("UPDATE direction_translations SET title=?, description=? WHERE direction_id=? AND lang_code=?");
        $ins = db()->prepare("INSERT INTO direction_translations(direction_id,lang_code,title,description) VALUES(?,?,?,?)");

        foreach ($allowedLangs as $lc) {
            $title = trim((string)($_POST["title_$lc"] ?? ''));
            $desc  = trim((string)($_POST["desc_$lc"]  ?? ''));

            $sel->execute([$id,$lc]);
            if ($sel->fetchColumn()) {
                $upd->execute([$title,$desc,$id,$lc]);
            } else {
                $ins->execute([$id,$lc,$title,$desc]);
            }
        }

        db()->commit();

        // PRG-редирект (без warning, даже если заголовки уже ушли)
        $to = '/admin/directions.php?msg=saved';
        if (!headers_sent()) header('Location: '.$to);
        else {
            echo '<meta http-equiv="refresh" content="0;url='.htmlspecialchars($to,ENT_QUOTES).'">';
            echo '<script>location.replace("'.htmlspecialchars($to,ENT_QUOTES).'")</script>';
        }
        exit;

    } catch (Throwable $e) {
        db()->rollBack();
        $error = $e->getMessage(); // выведи $error в форме ниже
    }
}
?>
<div class="card">
    <h2><?=$id?'Редактирование':'Добавление'?> направления</h2>
    <?php if(!empty($error)): ?><div class="badge" style="background:#7f1d1d"><?=$error?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="grid">
        <div class="grid-2">
            <div>
                <label>Slug</label>
                <input name="slug" required value="<?=htmlspecialchars($direction['slug'])?>">
            </div>
            <div>
                <label>Порядок</label>
                <input name="sort_order" type="number" value="<?=$direction['sort_order']?>">
            </div>
        </div>

        <div class="grid-2">
            <div>
                <label>Картинка (фон)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div>
                <label><input type="checkbox" name="is_active" <?=$direction['is_active']?'checked':''?>> Активно</label>
            </div>
        </div>

        <div class="lang-tabs">
            <?php foreach($allowedLangs as $i=>$lc): ?>
                <a href="#tab-<?=$lc?>" class="<?=!$i?'active':''?>" onclick="switchTab(event,'<?=$lc?>')"><?=strtoupper($lc)?></a>
            <?php endforeach; ?>
        </div>

        <?php foreach($allowedLangs as $i=>$lc):
            $row = $tr[$lc] ?? ['title'=>'','description'=>'']; ?>
            <div id="tab-<?=$lc?>" style="<?=$i?'display:none':''?>">
                <label>Название (<?=$lc?>)</label>
                <input name="title_<?=$lc?>" value="<?=htmlspecialchars($row['title'])?>">
                <label>Описание (<?=$lc?>)</label>
                <textarea name="desc_<?=$lc?>" class="rte" rows="4"><?=htmlspecialchars($row['description'])?></textarea>
            </div>
        <?php endforeach; ?>

        <div>
            <button class="btn btn-primary" type="submit">Сохранить</button>
            <a class="btn btn-gray" href="/admin/directions.php">Отмена</a>
        </div>
    </form>
</div>
<script>
    function switchTab(e, lc){
        e.preventDefault();
        document.querySelectorAll('[id^=tab-]').forEach(el=>el.style.display='none');
        document.querySelector('#tab-'+lc).style.display='block';
        document.querySelectorAll('.lang-tabs a').forEach(a=>a.classList.remove('active'));
        e.target.classList.add('active');
    }
</script>
</div></body></html>
