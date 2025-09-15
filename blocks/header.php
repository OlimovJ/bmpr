
<nav class="menu-classic menu-fixed menu-transparent light align-right" data-menu-anima="fade-in" style="background-color: #FFD300">
    <div class="container">
        <div class="menu-brand">
            <a href="/">
                <img class="logo-default scroll-hide" src="/logo22.png" alt="logo" />
                <img class="logo-retina scroll-hide" src="/logo22.png" alt="logo" />
                <img class="logo-default scroll-show" src="/logo22.png" alt="logo" />
                <img class="logo-retina scroll-show" src="/logo22.png" alt="logo" />
            </a>
        </div>
        <i class="menu-btn"></i>
        <div class="menu-cnt">
            <ul id="main-menu">
                <li><a href="/"><?= t('main', [], null, 'menu') ?></a></li>
                <li><a href="../about.php"><?= t('about-us', [], null, 'menu') ?></a></li>
                <li class="dropdown">
                    <a href="#"><?= t('proposals', [], null, 'menu') ?></a>
                    <ul>
                        <li><a href="../solution.php"><?= t('solutions', [], null, 'menu') ?></a></li>
                        <li><a href="../solution.php#directions"><?= t('directions', [], null, 'menu') ?></a></li>
                    </ul>
                </li>
                <li><a href="../vacancy.php"><?= t('vacancies', [], null, 'menu') ?></a></li>
                <li><a href="../results.php"><?= t('projects', [], null, 'menu') ?></a></li>
                <li><a href="../instruction.php"><?= t('manuals', [], null, 'menu') ?></a></li>
<!--                <li class="dropdown">-->
<!--                    <a href="#">Qo'llanmalar</a>-->
<!--                    <ul>-->
<!--                        <li><a href="#">Экспертлар фикри</a></li>-->
<!--                        <li><a href="#">Медиа таҳлиллар</a></li>-->
<!--                        <li><a href="#">Real Misollar</a></li>-->
<!--                        <li><a href="#">Amaliy Qo‘llanmalar (Мақола)</a></li>-->
<!--                        <li><a href="#">Trendlar va Innovatsiyalar</a></li>-->
<!--                    </ul>-->
<!--                </li>-->
<!--                -->
                <li><a href="../contact.php"><?= t('contacts', [], null, 'menu') ?></a></li>
            </ul>
            <div class="menu-right">
                <ul class="lan-menu">
                    <li class="dropdown">
                        <a href="/?lang=uz"><img src="" alt="" />UZ </a>
                        <ul>
                            <li><a href="/?lang=ru"><img src="" alt="" />RU</a></li>
                            <li><a href="/?lang=en"><img src="" alt="" />EN</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>