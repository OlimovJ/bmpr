<?php
// Требует bootstrap.php (db(), current_lang(), t())
if (!function_exists('db')) require_once __DIR__ . '/../bootstrap.php';

$TEAM_DIR_ID = 26; // ← если захочешь, можно вынести в конфиг
$lang = current_lang();

// берём активные материалы по направлению 26 с переводами
$sql = "SELECT m.id,
               m.cover_image AS photo,
               COALESCE(mt.title, m.slug)   AS name,
               COALESCE(mt.summary,'')      AS role
        FROM materials m
        LEFT JOIN material_translations mt
               ON mt.material_id = m.id AND mt.lang_code = ?
        WHERE m.is_active = 1 AND m.direction_id = ?
        ORDER BY m.publish_at DESC, m.id DESC";
$st = db()->prepare($sql);
$st->execute([$lang, $TEAM_DIR_ID]);
$team = $st->fetchAll();

if ($team):
?>
<section class="section-team wrap wrap--w1790 p-t-100 p-b-100 container" id="team">
    <div class="section-title m-b-50">
        <!--<h5 class="title-sub">Bizning jamoa</h5>-->
        <h2 class="title-1"><?= t('Our team', [], null, 'menu') ?></h2>
    </div>

    <div class="team-grid">
        <?php foreach ($team as $p):
            $img = $p['photo'] ?: '/images/avatar-placeholder.png'; // резерв
        ?>
        <article class="team-card">
            <div class="team-photo">
                <img src="<?= htmlspecialchars($img) ?>"
                     alt="<?= htmlspecialchars($p['name']) ?>">
            </div>
            <div class="team-body">
                <h3 class="team-name"><?= htmlspecialchars($p['name']) ?></h3>
                <?php if ($p['role'] !== ''): ?>
                    <div class="team-role"><?= htmlspecialchars($p['role']) ?></div>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<style>
/* ——— аккуратная сетка с адаптивом ——— */
.section-team .team-grid{
    display:grid; gap:28px;
    grid-template-columns:repeat(4,minmax(0,1fr));
}
@media (max-width:1200px){ .section-team .team-grid{grid-template-columns:repeat(3,1fr)} }
@media (max-width:900px) { .section-team .team-grid{grid-template-columns:repeat(2,1fr)} }
@media (max-width:560px) { .section-team .team-grid{grid-template-columns:1fr} }

.team-card{
    background:var(--card-bg, #fff); /* под тёмную тему; при светлой можно #fff */
    border-radius:18px; padding:24px; text-align:center; position:relative;
    box-shadow:0 10px 28px rgba(0,0,0,.12);
}
.team-photo{ width:140px; height:140px; border-radius:50%; overflow:hidden;
    margin:0 auto 16px; box-shadow:0 6px 16px rgba(0,0,0,.18);
}
.team-photo img{ width:100%; height:100%; object-fit:cover; display:block;
    transform:scale(1); transition:transform .4s ease;
}
.team-card:hover .team-photo img{ transform:scale(1.06) }
.team-name{ font-size:20px; font-weight:700; margin:4px 0; line-height:1.25 }
.team-role{ opacity:.85; font-size:14px }
</style>
<?php endif; ?>
