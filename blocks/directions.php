<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/linea-arrows/1.0.0/styles/linea-arrows.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/linea-basic/1.0.0/styles/linea-basic.min.css">

    <style>
        /* Стили для секции "Направления" */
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

        /* Стили для сетки */
        .directions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        /* Стили для ссылок-оберток */
        .direction-box-link {
            display: block;
            text-decoration: none;
            /*border-radius: 8px;*/
            overflow: hidden; /* Скрывает все, что выходит за рамки */
            transition: transform 0.3s ease;
        }
        .direction-box-link:hover {
            transform: scale(1.05); /* Эффект приближения при наведении */
        }

        /* Стили для карточек с фоном */
        .direction-box {
            position: relative; /* Необходимо для позиционирования подложки */
            height: 200px; /* Оптимальная высота для блока без описания */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-size: cover;
            background-position: center;
        }

        /* Полупрозрачная темная подложка */
        .direction-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgb(0 0 0 / 74%);
            z-index: 1; /* Подложка находится под текстом */
        }

        /* Контент карточки (заголовок) */
        .direction-box-content {
            position: relative;
            z-index: 2; /* Контент находится над подложкой */
            color: #fff; /* Цвет текста - белый */
        }

        .direction-box-content h3 {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;
            margin-right: 10px;
            margin-left: 10px;
            padding: 10px 10px;
            border: 1px solid white;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .direction-box-link:hover .direction-box-content h3 {
            background-color: rgba(255, 255, 255, 0.1); /* Легкий фон при наведении */
        }

        /* Адаптивность сетки */
        @media (max-width: 992px) {
            .directions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .directions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<!-- ===================== ОБНОВЛЕННЫЙ БЛОК С ФОНАМИ ===================== -->
<section class="section-base section-directions" id="directions">
    <div class="container">
        <div class="title">
            <h2><?= t('directions', [], null, 'main') ?></h2>
            <p><?= t('main-areas', [], null, 'main') ?></p>
        </div>
        <div class="directions-grid">

            <a href="../materials_dir1.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/construction.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('construction', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../savdo.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/trade.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('trade', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../turizm.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/tourism.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('tourism', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../transport.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/transport.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('Transport', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../biznes.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/entrepreneurship.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('Entrepreneurship', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../education.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/education.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('Education', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../healthy.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/healthcare.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('healthy', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../sanoat.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/industry.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('sanoat', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>

            <a href="../craft.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/craftsmanship.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('craft', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../moda.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/cosmetology.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('moda', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../art.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/art.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('art', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../sport.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/sport.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('Sport', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../ecology.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/eco.png');">
                    <div class="direction-box-content">
                        <h3><?= t('ecology', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../agriculture.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/agriculuture.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('agriculture', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../energy.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/energy.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('energy', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../science.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/science.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('science', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../service.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/services.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('services', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
            <a href="../ngo.php" class="direction-box-link">
                <div class="direction-box" style="background-image: url('/media/direction/NGO.jpeg');">
                    <div class="direction-box-content">
                        <h3><?= t('ngo', [], null, 'directions') ?></h3>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>
<!-- =================== КОНЕЦ ОБНОВЛЕННОГО БЛОКА =================== -->