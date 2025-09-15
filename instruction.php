<? include 'blocks/head.php';
require __DIR__ . '/bootstrap.php';
?>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/linea-arrows/1.0.0/styles/linea-arrows.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/linea-basic/1.0.0/styles/linea-basic.min.css">

    <style>
        /* ================================================= */
        /*          СТИЛИ ДЛЯ БЛОКА "НАПРАВЛЕНИЯ"            */
        /* ================================================= */
        .section-directions {
            padding-top: 80px;
            padding-bottom: 80px;
        }
        .section-directions .title {
            text-align: center;
            margin-bottom: 50px;
        }
        .section-directions .title h2 {
            font-size: 35px;
            font-weight: 600;
            color: #333;
        }
        .section-directions .title p {
            font-size: 18px;
            color: #777;
        }
        .directions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        .direction-box-link {
            display: block;
            text-decoration: none;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .direction-box-link:hover {
            transform: scale(1.05);
        }
        .direction-box {
            position: relative;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-size: cover;
            background-position: center;
        }
        .direction-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 1;
        }
        .direction-box-content {
            position: relative;
            z-index: 2;
            color: #fff;
        }
        .direction-box-content h3 {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;

            padding: 15px 25px;
            border: 2px solid white;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .direction-box-link:hover .direction-box-content h3 {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* ================================================= */
        /*           НОВЫЕ СТИЛИ ДЛЯ БЛОКА "УСЛУГИ"          */
        /* ================================================= */
        .section-services {
            background-color: #2B1C8E;
            padding: 100px 0;
            overflow: hidden;
        }
        .service-list {
            display: flex;
            flex-direction: column;
            gap: 25px; /* Расстояние между элементами */
        }
        .service-item a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            padding: 15px 20px;
            border-radius: 50px; /* Сильно скругленные края */
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .service-item a:hover {
            transform: translateX(15px); /* Сдвиг вправо при наведении */
            background-color: rgba(255, 255, 255, 0.05); /* Легкая подсветка */
        }
        .service-name {
            font-size: 48px; /* Крупный шрифт */
            font-weight: 500;
            color: #2B1C8E;
            flex-grow: 1; /* Занимает все доступное пространство */
            text-align: center;
        }
        .service-image-wrapper {
            width: 250px; /* Фиксированная ширина для изображений */
            height: 70px;  /* Фиксированная высота */
            border-radius: 50px; /* Полностью скругленные края */
            overflow: hidden;
            flex-shrink: 0; /* Не сжиматься */
        }
        .service-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Изображение полностью покрывает блок */
        }

        /* Адаптивность для мобильных устройств */
        @media (max-width: 992px) {
            .directions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .service-name {
                font-size: 36px;
            }
        }
        @media (max-width: 768px) {
            .directions-grid {
                grid-template-columns: 1fr;
            }
            .service-item a {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
                border-radius: 30px;
            }
            .service-item a:hover {
                transform: translateX(0) scale(1.03); /* Убираем сдвиг, добавляем увеличение */
            }
            /* Меняем порядок для красоты на мобильных */
            .service-item:nth-child(even) a {
                flex-direction: column-reverse;
            }
            .service-name {
                font-size: 28px;
            }
            .service-image-wrapper {
                width: 100%; /* На всю ширину */
            }
        }
    </style>
</head>

<body>
<div id="preloader"></div>
<? include 'blocks/header.php'; ?>
<header class="header-image ken-burn-center light" data-parallax="true" data-natural-height="500" data-natural-width="1920" data-bleed="0" data-image-src="media/hd-wide-6.jpg" data-offset="0">
    <div class="container">
        <h1 style="color: white"><?= t('manuals', [], null, 'menu') ?></h1>
        <h2><?= t('our services', [], null, 'menu') ?></h2>
        <ol class="breadcrumb">
            <li><a href="/"><?= t('main', [], null, 'menu') ?></a></li>
            <li><a href="/solution.php"><?= t('manuals', [], null, 'menu') ?>r</a></li>
        </ol>
    </div>
</header>
<main>

    <!-- ===================== НОВЫЙ БЛОК УСЛУГ ===================== -->
    <section class="section-base section-services" style="background-color: rgb(228, 237, 243);">
        <div class="container">
            <div class="service-list">

                <div class="service-item">
                    <a href="/opinion.php">
                        <div class="service-image-wrapper">
                            <img src="media/image-3.jpg" alt="Generative AI">
                        </div>
                        <span class="service-name"><?= t('expert opinion', [], null, 'page') ?></span>
                        <div class="service-image-wrapper">
                            <img src="media/image-1.jpg" alt="Generative AI">
                        </div>
                    </a>
                </div>

                <div class="service-item">
                    <a href="/media-tahlil.php">
                        <div class="service-image-wrapper">
                            <img src="media/training.jpg" alt="Insights & analytics">
                        </div>
                        <span class="service-name"><?= t('infographics', [], null, 'page') ?></span>
                        <div class="service-image-wrapper">
                            <img src="media/strategic.jpg" alt="Insights & analytics">
                        </div>
                    </a>
                </div>

                <div class="service-item">
                    <a href="/misollar.php">
                        <div class="service-image-wrapper">
                            <img src="media/event.jpg" alt="Earned-first creative">
                        </div>
                        <span class="service-name"><?= t('real Examples', [], null, 'page') ?></span>
                        <div class="service-image-wrapper">
                            <img src="media/image-4.jpg" alt="Earned-first creative">
                        </div>
                    </a>
                </div>

                <div class="service-item">
                    <a href="/amaliy.php">
                        <div class="service-image-wrapper">
                            <img src="media/image-3.jpg" alt="Marketing communications">
                        </div>
                        <span class="service-name"><?= t('Amaliy Qo‘llanmalar', [], null, 'page') ?></span>
                        <div class="service-image-wrapper">
                            <img src="media/image-1.jpg" alt="Marketing communications">
                        </div>
                    </a>
                </div>

                <div class="service-item">
                    <a href="/trendlar.php">
                        <div class="service-image-wrapper">
                            <img src="media/image-9.jpg" alt="Strategy & reputation">
                        </div>
                        <span class="service-name"><?= t('Trendlar va Innovatsiyalar', [], null, 'page') ?></span>
                        <div class="service-image-wrapper">
                            <img src="media/image-8.jpg" alt="Strategy & reputation">
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>
    <!-- =================== КОНЕЦ НОВОГО БЛОКА =================== -->

</main>
<? include 'blocks/footer.php'; ?>
</body>
</html>