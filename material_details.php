<?php
require __DIR__ . '/bootstrap.php';

$cfg   = require __DIR__ . '/config.php';
$BASE  = rtrim($cfg['base_url'] ?? '', '/');
$DEF   = $cfg['default_lang'] ?? 'uz';
$lang  = function_exists('current_lang') ? current_lang() : $DEF;

function asset_url($path, $BASE){ if(!$path) return $BASE.'/'; if(preg_match('~^(https?:)?//~',$path)) return $path; return ($path[0]==='/'?$BASE.$path:$BASE.'/'.$path); }
if (!function_exists('url_with_lang')) {
    function url_with_lang($path, array $params = [], $lang = null){
        global $cfg; $BASE=rtrim($cfg['base_url'] ?? '','/'); $lang=$lang ?: (function_exists('current_lang')?current_lang():($cfg['default_lang']??'uz'));
        if(!preg_match('~^(https?:)?//~',$path)){ if($path===''||$path[0]!=='/') $path='/'.$path; $path=$BASE.$path; }
        $params['lang']=$lang; $qs=http_build_query($params); return $path.($qs?('?'.$qs):'');
    }
}

$slug = $_GET['slug'] ?? '';
if ($slug === '') { http_response_code(404); exit('Not found'); }

// материал + направление + переводы (с фолбеком)
$sql = "SELECT m.*, d.id AS dir_id, d.slug AS dir_slug,
               COALESCE(mtL.title,   mtD.title,   m.slug) AS title,
               COALESCE(mtL.summary, mtD.summary, '')     AS summary,
               COALESCE(mtL.body,    mtD.body,    '')     AS body,
               COALESCE(dtL.title,   dtD.title,   d.slug) AS dir_title
        FROM materials m
        JOIN directions d ON d.id=m.direction_id
        LEFT JOIN material_translations mtL ON mtL.material_id=m.id AND mtL.lang_code=?
        LEFT JOIN material_translations mtD ON mtD.material_id=m.id AND mtD.lang_code=?
        LEFT JOIN direction_translations dtL ON dtL.direction_id=d.id AND dtL.lang_code=?
        LEFT JOIN direction_translations dtD ON dtD.direction_id=d.id AND dtD.lang_code=?
        WHERE m.slug=? AND m.is_active=1
        LIMIT 1";
$st = db()->prepare($sql);
$st->execute([$lang,$DEF,$lang,$DEF,$slug]);
$it = $st->fetch();
if (!$it) { http_response_code(404); exit('Material not found'); }

$cover = $it['cover_image'] ? asset_url($it['cover_image'],$BASE) : asset_url('/media/placeholder.jpg',$BASE);
$title = $it['title']; $summary = $it['summary']; $body = $it['body'];
$published = $it['publish_at'] ? date('d.m.Y', strtotime($it['publish_at'])) : '';
$dirTitle = $it['dir_title'];

// related (3 из того же направления)
$rel = db()->prepare("SELECT slug, cover_image,
                      COALESCE(mtL.title, mtD.title, m.slug) AS title
                      FROM materials m
                      LEFT JOIN material_translations mtL ON mtL.material_id=m.id AND mtL.lang_code=?
                      LEFT JOIN material_translations mtD ON mtD.material_id=m.id AND mtD.lang_code=?
                      WHERE m.is_active=1 AND m.direction_id=? AND m.slug<>?
                      ORDER BY m.publish_at DESC
                      LIMIT 3");
$rel->execute([$lang,$DEF,$it['direction_id'],$slug]);
$related = $rel->fetchAll();

include 'blocks/head.php';
?>
<body>
<?php include 'blocks/header.php'; ?>

<style>
    /* Hero */
    .hero-press{
        position:relative;min-height:420px;background:#111;border-radius:20px;overflow:hidden;     margin-top: 115px;
        background-image:url('<?=htmlspecialchars($cover)?>');background-size:cover;background-position:center;
    }
    .hero-press:before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.1) 0%, rgba(0,0,0,.65) 75%)}
    .hero-press .inner{position:absolute;left:24px;right:24px;bottom:24px;color:#fff}
    .pill{display:inline-block;font-weight:800;font-size:12px;letter-spacing:.08em;border:1.5px solid #fff;padding:6px 10px;border-radius:6px;margin-right:6px}
    .meta{opacity:.9;font-size:13px;margin-top:6px}
    .article{background:#fff;border-radius:16px;padding:24px;box-shadow:0 10px 25px rgba(0,0,0,.06)}
    .article .rte img{max-width:100%;height:auto;border-radius:10px}
    .related{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
    @media (max-width: 991px){ .related{grid-template-columns:1fr 1fr} }
    @media (max-width: 575px){ .related{grid-template-columns:1fr} }
    .rel-card{display:block;color:#111;text-decoration:none}
    .rel-card .thumb{position:relative;width:100%;padding-top:66.66%;border-radius:12px;overflow:hidden;background:#eee}
    .rel-card .thumb img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
    .rel-card:hover .title{text-decoration:underline}
</style>

<main class="section p-t-60 p-b-60" style="background:#faf7ee">
    <div class="container">
        <div class="hero-press">
            <div class="inner">
                <div>
                    <span class="pill"><?=htmlspecialchars(mb_strtoupper($dirTitle,'UTF-8'))?></span>
                </div>
                <h1 style="margin:8px 0 6pxl; color: white"><?=htmlspecialchars($title)?></h1>
                <?php if ($summary): ?><div style="opacity:.95;max-width:900px"><?=htmlspecialchars($summary)?></div><?php endif; ?>
                <div class="meta"><?=$published?></div>
            </div>
        </div>

        <hr class="space-sm"/>

        <article class="article">
            <div class="rte"><?=$body?></div>
        </article>

        <?php if ($related): ?>
            <hr class="space"/>
            <h3 style="margin-bottom:12px"><?= t('also from this section', [], null, 'page') ?></h3>
            <div class="related">
                <?php foreach ($related as $r):
                    $rimg = $r['cover_image'] ? asset_url($r['cover_image'],$BASE) : asset_url('/media/placeholder.jpg',$BASE);
                    $rurl = url_with_lang('/material_details.php',['slug'=>$r['slug']],$lang);
                    ?>
                    <a class="rel-card" href="<?=$rurl?>">
                        <div class="thumb"><img src="<?=htmlspecialchars($rimg)?>" alt="<?=htmlspecialchars($r['title'])?>"></div>
                        <div class="title" style="font-weight:800;margin-top:10px"><?=htmlspecialchars($r['title'])?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'blocks/footer.php'; ?>
</body>
</html>
