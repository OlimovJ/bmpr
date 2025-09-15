<?php
include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$allowedLangs = $cfg['allowed_langs'];
$id = (int)($_GET['id'] ?? 0);

$material = ['id'=>0,'direction_id'=>null,'slug'=>'','cover_image'=>null,'publish_at'=>date('Y-m-d H:i:s'),'is_active'=>1];
$tr = [];

//$dirs = db()->query("SELECT id, slug FROM directions WHERE is_active=1 ORDER BY sort_order, id")->fetchAll();

$stDirs = db()->prepare("
    SELECT d.id, d.slug,
           COALESCE(
               -- 1) перевод на нужном языке
               (SELECT tt.title
                  FROM direction_translations tt
                 WHERE tt.direction_id = d.id AND tt.lang_code = ? AND TRIM(tt.title) <> ''
                 LIMIT 1),
               -- 2) любой первый перевод, если нужного нет
               (SELECT tt2.title
                  FROM direction_translations tt2
                 WHERE tt2.direction_id = d.id AND TRIM(tt2.title) <> ''
                 LIMIT 1),
               -- 3) запасной вариант — slug
               d.slug
           ) AS title
    FROM directions d
    WHERE d.is_active = 1
    ORDER BY d.sort_order, d.id
");
$stDirs->execute([$defaultLang]);
$dirs = $stDirs->fetchAll(PDO::FETCH_ASSOC);

if ($id) {
    $st = db()->prepare("SELECT * FROM materials WHERE id=?");
    $st->execute([$id]);
    $material = $st->fetch() ?: $material;

    $st = db()->prepare("SELECT * FROM material_translations WHERE material_id=?");
    $st->execute([$id]);
    foreach($st->fetchAll() as $row) $tr[$row['lang_code']] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $direction_id = (int)($_POST['direction_id'] ?? 0);
    $slug        = trim((string)($_POST['slug'] ?? ''));
    $publish_at  = trim((string)($_POST['publish_at'] ?? ''));
    if ($publish_at === '') $publish_at = date('Y-m-d H:i:s');
    $active      = !empty($_POST['is_active']) ? 1 : 0;

    try {
        db()->beginTransaction();

        // текущая обложка при редактировании
        $cover = null;
        if ($id) {
            $stCov = db()->prepare("SELECT cover_image FROM materials WHERE id=?");
            $stCov->execute([$id]);
            $cover = $stCov->fetchColumn() ?: null;
        }
        // новая обложка (если загружена)
        if (!empty($_FILES['cover']['name']) && is_uploaded_file($_FILES['cover']['tmp_name'])) {
            $cover = save_image_upload('cover', 'materials');
        }

        // upsert в materials
        if ($id) {
            $q = "UPDATE materials
                  SET direction_id=?, slug=?, cover_image=?, publish_at=?, is_active=?, updated_at=NOW()
                  WHERE id=?";
            db()->prepare($q)->execute([$direction_id,$slug,$cover,$publish_at,$active,$id]);
        } else {
            $q = "INSERT INTO materials(direction_id, slug, cover_image, publish_at, is_active, created_at, updated_at)
                  VALUES(?,?,?,?,?,NOW(),NOW())";
            db()->prepare($q)->execute([$direction_id,$slug,$cover,$publish_at,$active]);
            $id = (int)db()->lastInsertId();
        }

        // переводы
        $sel = db()->prepare("SELECT 1 FROM material_translations WHERE material_id=? AND lang_code=?");
        $upd = db()->prepare("UPDATE material_translations SET title=?, summary=?, body=? WHERE material_id=? AND lang_code=?");
        $ins = db()->prepare("INSERT INTO material_translations(material_id,lang_code,title,summary,body) VALUES(?,?,?,?,?)");

        foreach ($allowedLangs as $lc) {
            $title   = trim((string)($_POST["title_$lc"]   ?? ''));
            $summary = trim((string)($_POST["summary_$lc"] ?? ''));
            $body    = trim((string)($_POST["body_$lc"]    ?? ''));

            $sel->execute([$id,$lc]);
            if ($sel->fetchColumn()) {
                $upd->execute([$title,$summary,$body,$id,$lc]);
            } else {
                $ins->execute([$id,$lc,$title,$summary,$body]);
            }
        }

        db()->commit();

        // PRG-редирект (без warning даже если где-то уже есть вывод)
        $to = '/admin/materials.php?msg=saved';
        if (!headers_sent()) {
            header('Location: '.$to);
        } else {
            echo '<meta http-equiv="refresh" content="0;url='.htmlspecialchars($to,ENT_QUOTES).'">';
            echo '<script>location.replace("'.htmlspecialchars($to,ENT_QUOTES).'")</script>';
        }
        exit;

    } catch (Throwable $e) {
        db()->rollBack();
        $error = $e->getMessage(); // отобрази ниже в форме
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
                    <?php foreach ($dirs as $d): ?>
                        <option value="<?=$d['id']?>" <?=$material['direction_id']==$d['id']?'selected':''?>>
                            <?=htmlspecialchars($d['title'])?>
                        </option>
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
