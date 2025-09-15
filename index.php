<?
require __DIR__ . '/bootstrap.php';

$cfg   = require __DIR__ . '/config.php';
$BASE  = rtrim($cfg['base_url'] ?? '', '/');
$DEF   = $cfg['default_lang'] ?? 'uz';
$lang  = function_exists('current_lang') ? current_lang() : ($DEF);

// helpers
if (!function_exists('url_with_lang')) {
    function url_with_lang($path, array $params = [], $lang = null){
        global $cfg;
        $BASE = rtrim($cfg['base_url'] ?? '', '/');
        $lang = $lang ?: (function_exists('current_lang') ? current_lang() : ($cfg['default_lang'] ?? 'uz'));
        if (!preg_match('~^(https?:)?//~', $path)) { if ($path === '' || $path[0] !== '/') $path = '/'.$path; $path = $BASE.$path; }
        $params['lang'] = $lang; $qs = http_build_query($params);
        return $path . ($qs ? ('?'.$qs) : '');
    }
}
function asset_url($path, $BASE){ if (!$path) return $BASE.'/'; if (preg_match('~^(https?:)?//~',$path)) return $path; return ($path[0]==='/'?$BASE.$path:$BASE.'/'.$path); }

// параметры
$DIR_ID = 2;               // << тут ваше направление
$LIMIT  = 24;
$PLACEHOLDER = '/media/placeholder.jpg';

// заголовок направления (для подписи)
$dt = db()->prepare("SELECT COALESCE(dtL.title, dtD.title, d.slug) AS dir_title
                     FROM directions d
                     LEFT JOIN direction_translations dtL ON dtL.direction_id=d.id AND dtL.lang_code=?
                     LEFT JOIN direction_translations dtD ON dtD.direction_id=d.id AND dtD.lang_code=?
                     WHERE d.id=? LIMIT 1");
$dt->execute([$lang,$DEF,$DIR_ID]);
$dirRow = $dt->fetch();
$dirTitle = $dirRow['dir_title'] ?? 'Materials';

// берем материалы
$sql = "SELECT m.slug, m.cover_image, m.publish_at,
               COALESCE(mtL.title,   mtD.title,   m.slug) AS title,
               COALESCE(mtL.summary, mtD.summary, '')     AS summary
        FROM materials m
        LEFT JOIN material_translations mtL ON mtL.material_id=m.id AND mtL.lang_code=?
        LEFT JOIN material_translations mtD ON mtD.material_id=m.id AND mtD.lang_code=?
        WHERE m.is_active=1 AND m.direction_id=?
        ORDER BY m.publish_at DESC, m.id DESC
        LIMIT $LIMIT";
$st = db()->prepare($sql);
$st->execute([$lang,$DEF,$DIR_ID]);
$rows = $st->fetchAll();

include 'blocks/head.php'; ?>
<body>
<div id="preloader"></div>
<? include 'blocks/header.php'; ?>
<main>

    <!-- HERO with background video ONLY (no text, no buttons, no image) -->
    <section class="section-home-one no-padding-y hero-video">
        <video class="hero-bg"
               autoplay
               muted
               loop
               playsinline
               preload="metadata"
               poster="/media/hd-1.jpg"
               aria-label="Background video">
            <source src="/media/hero.webm" type="video/webm">
            <source src="logo.mp4"  type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <!-- без контента -->
    </section>


    <? include 'blocks/main-about.php'; ?>
    <? include 'blocks/main-solution.php'; ?>

    <section class="section-base">
        <div class="container">
            <div class="row align-items-center" data-anima="fade-bottom" data-time="1000">
                <div class="col-lg-6">
                    <div class="title white-c" >
                        <h2 style=""><?= t('when you work with us, you will achieve the following:', [], null, 'page') ?></h2>
                        <p></p>
                    </div>
                    <p>
                        <?= t('we turn your ideas into impactful stories, strengthen your image, and protect it with confidence.', [], null, 'page') ?>
                    </p>
                    <hr class="space-sm" />
                    <ul class="accordion-list">
                        <li>
                            <a href="#"><?= t('recognition', [], null, 'page') ?></a>
                            <div class="content">
                                <p>
                                    <?= t('we deliver your brand, values, and story to the right audience at the right time.', [], null, 'page') ?>
                                    </p>
                            </div>
                        </li>

                        <li>
                            <a href="#"><?= t('reliable image', [], null, 'page') ?></a>
                            <div class="content">
                                <p>
                                    <?= t('we build credibility and trust in every interaction you have.', [], null, 'page') ?>
                                </p>
                            </div>
                        </li>
                        <li>
                            <a href="#"><?= t('strong connections', [], null, 'page') ?></a>
                            <div class="content">
                                <p>
                                    <?= t('we build long-term and productive relationships with the media, partners, and customers.', [], null, 'page') ?>
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <img src="media/box-3.png" alt="" />
                </div>
            </div>
        </div>
    </section>
    <style>
        .section-head{
            display:flex; align-items:center; justify-content:space-between; gap:20px;
        }
        .btn-outline{
            display:inline-flex; align-items:center; justify-content:center;
            padding:12px 18px; border:1.5px solid #111; border-radius:8px;
            font-weight:700; line-height:1; color:#111; text-decoration:none;
            background:transparent; transition:background .2s, color .2s, transform .15s;
        }
        .btn-outline:hover{ background:#111; color:#fff; transform:translateY(-1px); }
    </style>
    <? include 'blocks/directions.php'; ?>
    <section class="section-base section-overflow-top">

        <main id="main">
            <section class="section p-t-80 p-b-30" style="background:#faf7ee">
                <div class="container">
                    <?php
                    // текст кнопки по текущему языку (опционально)
                    $btnText = [
                        'uz' => 'Barcha yangiliklar',
                        'ru' => 'Все новости',
                        'en' => 'All news',
                    ];
                    $curr = function_exists('current_lang') ? current_lang() : 'uz';
                    $label = $btnText[$curr] ?? $btnText['en'];
                    ?>
                    <div class="section-head">
                        <h2 class="title-1" style="margin:0"><?= t('latest news', [], null, 'page') ?></h2>
                        <a class="btn-outline" href="<?=htmlspecialchars(url_with_lang('/news.php'))?>">
                            <?=htmlspecialchars($label)?>
                        </a>
                    </div>

                    <style>
                        /* GRID */
                        .press-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:36px}
                        @media (max-width:1400px){.press-grid{grid-template-columns:repeat(3,1fr)}}
                        @media (max-width:992px){ .press-grid{grid-template-columns:repeat(2,1fr)}}
                        @media (max-width:576px){ .press-grid{grid-template-columns:1fr}}

                        /* CARD */
                        .press-card{display:block;color:#111;text-decoration:none;     margin-top: 50px;}
                        .press-thumb{position:relative;width:100%;padding-top:100%;border-radius:10px;overflow:hidden;background:#e9e9e9; clip-path: polygon(0px 0px, 100% 0px, 100% 100%, 15% 100%, 0px 85%);}
                        .press-thumb img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
                        /* «срезанный» угол как на примере */
                        .press-thumb:after{
                        }

                        .press-badges{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0 10px}
                        .pill{display:inline-block;font-weight:700;font-size:12px;letter-spacing:.08em;
                            border:1.5px solid #111;padding:5px 9px;border-radius:6px}
                        .press-title{font-weight:800;line-height:1.25;margin:6px 0 6px;font-size:18px}
                        .press-excerpt{color:#444;line-height:1.45;font-size:14px}
                        .press-meta{color:#7a7a7a;font-size:12px;margin-top:8px}
                        .press-card:hover .press-title{text-decoration:underline}
                    </style>

                    <div class="press-grid">
                        <?php if ($rows): foreach ($rows as $r):
                            $img = $r['cover_image'] ? asset_url($r['cover_image'],$BASE) : asset_url($PLACEHOLDER,$BASE);
                            $url = url_with_lang('/material_details.php',['slug'=>$r['slug']],$lang);
                            $date = $r['publish_at'] ? date('d M Y', strtotime($r['publish_at'])) : '';
                            $summary = $r['summary'] ? mb_substr($r['summary'],0,140,'UTF-8') . (mb_strlen($r['summary'],'UTF-8')>140?'…':'') : '';
                            ?>
                            <a class="press-card" href="<?=$url?>">
                                <div class="press-thumb"><img src="<?=htmlspecialchars($img)?>" alt="<?=htmlspecialchars($r['title'])?>"></div>
                                <div class="press-badges">
                                    <!--                                <span class="pill">NEWS</span>-->
                                    <span class="pill"><?=mb_strtoupper($dirTitle,'UTF-8')?></span>
                                </div>
                                <div class="press-title"><?=htmlspecialchars($r['title'])?></div>
                                <?php if ($summary): ?><div class="press-excerpt"><?=htmlspecialchars($summary)?></div><?php endif; ?>
                                <?php if ($date): ?><div class="press-meta"><?=$date?></div><?php endif; ?>
                            </a>
                        <?php endforeach; else: ?>
                            <div style="grid-column:1/-1;padding:24px;border:1px dashed #ccc;border-radius:10px;text-align:center">
                                Hozircha materiallar yo‘q. Tez orada yangilanadi.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
    </section>

</main>
<i class="scroll-top-btn scroll-top show"></i>
<? include 'blocks/footer.php'; ?>

<!-- Respect prefers-reduced-motion -->
<script>
    try {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.hero-video .hero-bg').forEach(v => v.pause());
        }
    } catch (e) {}
</script>
</body>
</html>
