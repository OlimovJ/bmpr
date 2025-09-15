<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BM agency</title>
    <meta name="description" content="">
    <link rel="stylesheet" href="/themekit/css/bootstrap-grid.css">
    <link rel="stylesheet" href="/themekit/css/style.css">
    <link rel="stylesheet" href="/themekit/css/glide.css">
    <link rel="stylesheet" href="/themekit/css/magnific-popup.css">
    <link rel="stylesheet" href="/themekit/css/content-box.css">
    <link rel="stylesheet" href="/themekit/css/contact-form.css">
    <link rel="stylesheet" href="/themekit/css/media-box.css">
    <link rel="stylesheet" href="/skin.css">
    <link rel="icon" href="/media/favicon.png">

    <!-- Extra styles for the video hero -->
    <style>
        .hero-video {
            position: relative;
            min-height: clamp(480px, 62vw, 920px);
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        .hero-video .hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            pointer-events: none;
            z-index: 0;
        }
        .hero-video .hero-overlay {
            position: absolute;
            inset: 0;
            /*background: linear-gradient(0deg, rgba(0,0,0,.55), rgba(0,0,0,.25));*/
            z-index: 1;
        }
        /* Мягкий переход к следующему белому блоку */
        .hero-video::after{
            content:"";
            position:absolute; left:0; right:0; bottom:0; height:80px;
            background: linear-gradient(to bottom, rgba(0,0,0,0), #ffffff 30%);
            z-index: 2; pointer-events:none;
        }
        /* Контент (если появится в будущем) поверх видео */
        .hero-video .container { position: relative; z-index: 3; }

        @media (max-width: 767.98px) { .hero-video { min-height: 520px; } }
        @media (prefers-reduced-motion: reduce) {
            .hero-video .hero-bg { animation: none !important; }
        }
    </style>
</head>