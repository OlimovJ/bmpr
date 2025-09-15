<? include 'blocks/head.php';
require __DIR__ . '/bootstrap.php';
?>
<body>
    <div id="preloader"></div>
    <? include 'blocks/header.php'; ?>
    <header class="header-image ken-burn-center light" data-parallax="true" data-natural-height="500" data-natural-width="1920" data-bleed="0" data-image-src="/media/hd-wide-2.jpg" data-offset="0">
        <div class="container">
            <h1 style="color: white"><?= t('about-us', [], null, 'page') ?></h1>
            <h2>BM Agency</h2>
            <ol class="breadcrumb">
                <li><a href="/"><?= t('homepage', [], null, 'page') ?></a></li>
                <li><a href="#"><?= t('about-us', [], null, 'page') ?></a></li>
            </ol>
        </div>
    </header>
    <main>
        <section class="section-base">
            <div class="container">


                <div class="row">
                    <div class="title">
                        <h2><?= t('about-us', [], null, 'page') ?></h2>
                    </div>
                    <div class="col-lg-12">
                        <p>BM PR Agency — O‘zbekistonda jamoatchilik bilan aloqalar sohasini yangi bosqichga olib chiqishni maqsad qilgan innovasion agentlik. Biz mahalliy brendlar sonini oshirish, ularni ichki va xalqaro bozorda milliy ruh va zamonaviy uslub uyg‘unligida namoyon etish orqali raqobatbardosh muhit yaratamiz.
                            Agentligimiz davlat va xususiy sektorda zamonaviy PR standartlarini joriy etish, shaxsiy va korporativ brending, krizis kommunikasiya, media loyihalar va ijtimoiy tarmoqlar boshqaruvi yo‘nalishlarida faoliyat yuritadi. BM PR Agency — ishonch, shaffoflik va professional media xizmatlar markazi.
                        </p>
                    </div>
                </div>

                <div class="row">
                    <h2><?= t('Our Mission and Values', [], null, 'page') ?></h2>
                    <div class="col-lg-12">
                        <p>&bull; Har bir loyiha aniq brif va texnik topshiriq asosida amalga oshiriladi<br />&bull; Shartnomada ko&lsquo;rsatilgan shartlar va muddatlarga qat'iy amal qilinadi<br />&bull; Barcha ma'lumotlar maxfiy saqlanadi<br />&bull; Mijoz ehtiyojlariga mos tarif va yechimlar taklif etiladi</p>
                    </div>
                </div>
                <div class="row">
                    <h3><?= t('Principles of working with clients', [], null, 'page') ?></h3>
                    <div class="col-lg-12">
                        <p>
                        <p>&bull; Jamoatchilik bilan aloqalar madaniyatini rivojlantirish<br />&bull; Mijozlar reputasiyasini muhofaza qilish va mustahkamlash<br />&bull; Shaffoflik, axloq va innovasion yondashuv<br />&bull; Maxfiylikka qat'iy rioya qilish</p>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <h2><?= t('Harmonizing the national spirit', [], null, 'page') ?></h2>
                    <div class="col-lg-12">
                        <p>
                        <p>&bull; Jamoatchilik bilan aloqalar madaniyatini rivojlantirish<br />&bull; Mijozlar reputasiyasini muhofaza qilish va mustahkamlash<br />&bull; Shaffoflik, axloq va innovasion yondashuv<br />&bull; Maxfiylikka qat'iy rioya qilish</p>
                        </p>
                        <p>BM PR Agency milliy qiymatlarni zamonaviy PR yechimlariga uyg&lsquo;unlashtirishga katta e'tibor qaratadi. Logotip, banner, kontent va tadbirlarda milliy naqshlar, ornamentlar va ranglardan foydalaniladi. Xabarlar va matnlarda xalq maqollari, milliy iboralar va tarixiy ruh elementlari o&lsquo;rinli qo&lsquo;llanadi.<br />Tadbirlarda milliy musiqa, libos va suvenirlar bilan boyitilgan atmosfera yaratiladi. Shu yo&lsquo;l bilan biz milliy madaniy merosni targ&lsquo;ib qilamiz va yangi brendlar paydo bo&lsquo;lishiga hissa qo&lsquo;shamiz.<h3>
                            <h4>Biz bilan hamkorlik qilish &mdash; maqsadingizni tushunadigan, orzularingizni bo&lsquo;lishadigan va muvaffaqiyatingiz uchun sidqidildan mehnat qiladigan ishonchli hamkorga ega bo&lsquo;lish demakdir!</h4>
                    </div>
                </div>

                <hr class="space" />
            </div>
            
        </section>
        <? include 'blocks/team.php'; ?>
    </main>
<? include 'blocks/footer.php'; ?>
</body>
</html>