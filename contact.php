<? include 'blocks/head.php';
require __DIR__ . '/bootstrap.php';
?>
<body>
<div id="preloader"></div>
<? include 'blocks/header.php'; ?>
<header class="header-image ken-burn-center light" data-parallax="true" data-natural-height="500" data-natural-width="1920" data-bleed="0" data-image-src="media/hd-wide-2.jpg" data-offset="0">
    <div class="container">
        <h1 style="color: white"><?= t('communication', [], null, 'contact') ?></h1>
        <h2><?= t('contact us', [], null, 'contact') ?></h2>
        <ol class="breadcrumb">
            <li><a href="/"><?= t('homepage', [], null, 'menu') ?></a></li>
            <li><a href="#"><?= t('communication', [], null, 'contact') ?></a></li>
        </ol>
    </div>
</header>
<main>
    <section class="section-base">
        <div class="container">
            <hr class="space-lg" />
            <div class="row">
                <div class="col-lg-8">
                    <div class="title">
                        <h2><?= t('our address', [], null, 'contact') ?></h2>
                        <p><?= t('map', [], null, 'contact') ?></p>
                    </div>
                    <!-- Google Maps iframe -->
                    <div style="border-radius:12px; overflow:hidden;">
                        <iframe 
                            src="https://yandex.com/map-widget/v1/?um=constructor%3A35900cb1d46945367b36e55a546a57854a95a5f10f4128fcf20bee54311c7817&amp;source=constructor"
                            width="100%" 
                            height="450" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
                <div class="col-lg-4">
                    <hr class="space visible-md" />
                    <div class="title">
                        <h2><?= t('contacts', [], null, 'contact') ?></h2>
                        <p><?= t('information', [], null, 'contact') ?></p>
                    </div>
                    <p>
                        Lorem ipsum dolor sit ametete consecte turerno adipiscing elitsed do eiusmod tempo incididunt utlabore et dolore aliqua.
                    </p>
                    <ul class="text-list text-list-line">
                        <li><b>Address:</b><hr /><p><?= t('address', [], null, 'contact') ?></p></li>
                        <li><b>Web</b><hr /><p>bmpr.uz</p></li>
                        <li><b>Email</b><hr /><p>info@bmpr.uz</p></li>
                        <li><b>Phone</b><hr /><p>(+998) 77 105-60-00</p></li>
                    </ul>
                    <hr class="space-sm" />
                    <div class="icon-links icon-social icon-links-button social-colors">
                        <a class="facebook"><i class="icon-facebook"></i></a>
                        <a class="twitter"><i class="icon-twitter"></i></a>
                        <a class="instagram"><i class="icon-instagram"></i></a>
                        <a class="pinterest"><i class="icon-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<? include 'blocks/footer.php'; ?>
</body>
</html>
