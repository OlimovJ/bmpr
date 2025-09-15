<?php
include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$allowedLangs = $cfg['allowed_langs'];
$id = (int)($_GET['id'] ?? 0);

$material = ['id'=>0,'direction_id'=>null,'slug'=>'','cover_image'=>null,'publish_at'=>date('Y-m-d H:i:s'),'is_active'=>1];
$tr = [];

$dirs = db()->query("SELECT id, slug FROM directions WHERE is_active=1 ORDER BY sort_order, id")->fetchAll();

if ($id) {
    $st = db()->prepare("SELECT * FROM materials WHERE id=?");
    $st->execute([$id]);
    $material = $st->fetch() ?: $material;

    $st = db()->prepare("SELECT * FROM material_translations WHERE material_id=?");
    $st->execute([$id]);
    foreach($st->fetchAll() as $row) $tr[$row['lang_code']] = $row;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $direction_id = (int)($_POST['direction_id'] ?? 0);
    $slug = trim($_POST['slug'] ?? '');
    $publish_at = trim($_POST['publish_at'] ?? date('Y-m-d H:i:s'));
    $active = isset($_POST['is_active']) ? 1 : 0;

    try {
        db()->beginTransaction();
        $cover = $material['cover_image'];
        if (!empty($_FILES['cover']['name'])) {
            $cover = save_image_upload('cover', 'materials');
        }

        if ($id) {
            $q = "UPDATE materials SET direction_id=?, slug=?, cover_image=?, publish_at=?, is_active=?, updated_at=NOW() WHERE id=?";
            db()->prepare($q)->execute([$direction_id,$slug,$cover,$publish_at,$active,$id]);
        } else {
            $q = "INSERT INTO materials(direction_id, slug, cover_image, publish_at, is_active) VALUES(?,?,?,?,?)";
            db()->prepare($q)->execute([$direction_id,$slug,$cover,$publish_at,$active]);
            $id = (int)db()->lastInsertId();
        }

        foreach($allowedLangs as $lc){
            $title = trim($_POST["title_$lc"] ?? '');
            $summary = trim($_POST["summary_$lc"] ?? '');
            $body  = trim($_POST["body_$lc"] ?? '');
            $exists = db()->prepare("SELECT id FROM material_translations WHERE material_id=? AND lang_code=?");
            $exists->execute([$id,$lc]);
            if ($exists->fetch()) {
                db()->prepare("UPDATE material_translations SET title=?, summary=?, body=? WHERE material_id=? AND lang_code=?")
                    ->execute([$title,$summary,$body,$id,$lc]);
            } else {
                db()->prepare("INSERT INTO material_translations(material_id,lang_code,title,summary,body) VALUES(?,?,?,?,?)")
                    ->execute([$id,$lc,$title,$summary,$body]);
            }
        }

        db()->commit();
        header('Location: /admin/materials.php'); exit;
    } catch(Throwable $e) {
        db()->rollBack();
        $error = $e->getMessage();
    }
}
?>
<div class="card">
    <h2><?=$id?'Редактирование':'Добавление'?> материала</h2>
    <?php if(!empty($error)): ?><div class="badge" style="background:#7f1d1d"><?=$error?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="grid">
        <div class="grid-2">
            <div>
                <label>Направление</label>
                <select name="direction_id" required>
                    <option value="">— выберите —</option>
                    <?php foreach($dirs as $d): ?>
                        <option value="<?=$d['id']?>" <?=$material['direction_id']==$d['id']?'selected':''?>><?=$d['slug']?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Slug</label>
                <input name="slug" required value="<?=htmlspecialchars($material['slug'])?>">
            </div>
        </div>

        <div class="grid-2">
            <div>
                <label>Обложка</label>
                <input type="file" name="cover" accept="image/*">
            </div>
            <div>
                <label>Дата публикации</label>
                <input name="publish_at" value="<?=htmlspecialchars($material['publish_at'])?>">
                <label style="display:block;margin-top:8px">
                    <input type="checkbox" name="is_active" <?=$material['is_active']?'checked':''?>> Активно
                </label>
            </div>
        </div>

        <div class="lang-tabs">
            <?php foreach($allowedLangs as $i=>$lc): ?>
                <a href="#tab-<?=$lc?>" class="<?=!$i?'active':''?>" onclick="switchTab(event,'<?=$lc?>')"><?=strtoupper($lc)?></a>
            <?php endforeach; ?>
        </div>

        <?php foreach($allowedLangs as $i=>$lc):
            $row = $tr[$lc] ?? ['title'=>'','summary'=>'','body'=>'']; ?>
            <div id="tab-<?=$lc?>" style="<?=$i?'display:none':''?>">
                <label>Заголовок (<?=$lc?>)</label>
                <input name="title_<?=$lc?>" value="<?=htmlspecialchars($row['title'])?>">
                <label>Кратко (<?=$lc?>)</label>
                <textarea name="summary_<?=$lc?>" rows="3"><?=htmlspecialchars($row['summary'])?></textarea>
                <label>Текст (<?=$lc?>)</label>
                <textarea name="body_<?=$lc?>" class="rte" rows="8"><?=htmlspecialchars($row['body'])?></textarea>
            </div>
        <?php endforeach; ?>

        <div>
            <button class="btn btn-primary" type="submit">Сохранить</button>
            <a class="btn btn-gray" href="/admin/materials.php">Отмена</a>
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
