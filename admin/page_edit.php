<?php
include __DIR__ . '/_layout.php';
$cfg = require __DIR__ . '/../config.php';
$allowedLangs = $cfg['allowed_langs'];

$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
$pageRow = array('id'=>0,'slug'=>'','is_active'=>1,'recipient_email'=>null);
$tr = array();

if ($id) {
    $st = db()->prepare("SELECT * FROM pages WHERE id=?");
    $st->execute(array($id));
    $tmp = $st->fetch();
    if ($tmp) $pageRow = $tmp;

    $st = db()->prepare("SELECT * FROM page_translations WHERE page_id=?");
    $st->execute(array($id));
    foreach($st->fetchAll() as $row){ $tr[$row['lang_code']] = $row; }
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $slug   = trim(isset($_POST['slug']) ? $_POST['slug'] : '');
    $active = isset($_POST['is_active']) ? 1 : 0;
    $recip  = trim(isset($_POST['recipient_email']) ? $_POST['recipient_email'] : null);

    try{
        db()->beginTransaction();

        if ($id) {
            $q = "UPDATE pages SET slug=?, is_active=?, recipient_email=?, updated_at=NOW() WHERE id=?";
            db()->prepare($q)->execute(array($slug,$active,$recip,$id));
        } else {
            $q = "INSERT INTO pages(slug,is_active,recipient_email) VALUES(?,?,?)";
            db()->prepare($q)->execute(array($slug,$active,$recip));
            $id = (int)db()->lastInsertId();
        }

        foreach($allowedLangs as $lc){
            $title = trim(isset($_POST["title_$lc"]) ? $_POST["title_$lc"] : '');
            $body  = trim(isset($_POST["body_$lc"]) ? $_POST["body_$lc"] : '');
            $seo_t = trim(isset($_POST["seo_title_$lc"]) ? $_POST["seo_title_$lc"] : '');
            $seo_d = trim(isset($_POST["seo_desc_$lc"]) ? $_POST["seo_desc_$lc"] : '');

            $exists = db()->prepare("SELECT id FROM page_translations WHERE page_id=? AND lang_code=?");
            $exists->execute(array($id,$lc));
            if ($exists->fetch()) {
                db()->prepare("UPDATE page_translations SET title=?, body=?, seo_title=?, seo_description=? WHERE page_id=? AND lang_code=?")
                    ->execute(array($title,$body,$seo_t,$seo_d,$id,$lc));
            } else {
                db()->prepare("INSERT INTO page_translations(page_id,lang_code,title,body,seo_title,seo_description) VALUES(?,?,?,?,?,?)")
                    ->execute(array($id,$lc,$title,$body,$seo_t,$seo_d));
            }
        }

        db()->commit();
        header('Location: /admin/pages.php'); exit;
    } catch (Throwable $e){
        db()->rollBack(); $error = $e->getMessage();
    }
}
?>
<div class="card">
    <h2><?=$id?'Редактирование страницы':'Создание страницы'?></h2>
    <?php if(!empty($error)): ?><div class="badge" style="background:#7f1d1d"><?=$error?></div><?php endif; ?>

    <form method="post" class="grid">
        <div class="grid-2">
            <div>
                <label>Slug</label>
                <input name="slug" required value="<?=htmlspecialchars($pageRow['slug'])?>" placeholder="about / contact / ...">
            </div>
            <div>
                <label>E-mail (для contact-формы, опционально)</label>
                <input name="recipient_email" type="email" value="<?=htmlspecialchars($pageRow['recipient_email'])?>">
                <label style="display:block;margin-top:8px">
                    <input type="checkbox" name="is_active" <?=$pageRow['is_active']?'checked':''?>> Активно
                </label>
            </div>
        </div>

        <div class="lang-tabs">
            <?php foreach($allowedLangs as $i=>$lc): ?>
                <a href="#tab-<?=$lc?>" class="<?=$i===0?'active':''?>" onclick="switchTab(event,'<?=$lc?>')"><?=strtoupper($lc)?></a>
            <?php endforeach; ?>
        </div>

        <?php foreach($allowedLangs as $i=>$lc):
            $row = isset($tr[$lc]) ? $tr[$lc] : array('title'=>'','body'=>'','seo_title'=>'','seo_description'=>''); ?>
            <div id="tab-<?=$lc?>" style="<?=$i?'display:none':''?>">
                <label>Заголовок (<?=$lc?>)</label>
                <input name="title_<?=$lc?>" value="<?=htmlspecialchars($row['title'])?>">
                <label>Тело/контент (<?=$lc?>)</label>
                <textarea name="body_<?=$lc?>" class="rte" rows="10"><?=htmlspecialchars($row['body'])?></textarea>
                <div class="grid-2">
                    <div>
                        <label>SEO Title (<?=$lc?>)</label>
                        <input name="seo_title_<?=$lc?>" value="<?=htmlspecialchars($row['seo_title'])?>">
                    </div>
                    <div>
                        <label>SEO Description (<?=$lc?>)</label>
                        <input name="seo_desc_<?=$lc?>" value="<?=htmlspecialchars($row['seo_description'])?>">
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div>
            <button class="btn btn-primary" type="submit">Сохранить</button>
            <a class="btn btn-gray" href="/admin/pages.php">Отмена</a>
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
