<?php
require __DIR__ . '/../bootstrap.php';
if (empty($_SESSION['admin_id'])) { header('Location: /admin/login.php'); exit; }
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админка</title>
    <style>
        .pagination{display:flex;gap:8px;flex-wrap:wrap;margin:12px 0}
        .pagination a,.pagination span{padding:6px 10px;border-radius:8px;background:#1f2937;color:#e2e8f0;text-decoration:none}
        .pagination .active{background:var(--primary);color:#fff}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
        .filters input,.filters select{min-width:180px}
        :root{--bg:#0b1220;--card:#0f172a;--muted:#94a3b8;--text:#e2e8f0;--primary:#2563eb}
        body{margin:0;background:var(--bg);color:var(--text);font-family:system-ui,Arial}
        .nav{display:flex;gap:12px;align-items:center;padding:12px 16px;background:#0f172a;position:sticky;top:0}
        .nav a{color:var(--text);text-decoration:none;padding:8px 10px;border-radius:10px}
        .nav a:hover{background:#111827}
        .container{padding:20px;max-width:1100px;margin:0 auto}
        .card{background:var(--card);border-radius:16px;padding:16px;margin-bottom:16px;border:1px solid #1f2937}
        .table{width:100%;border-collapse:collapse}
        .table th,.table td{padding:10px;border-bottom:1px solid #1f2937}
        .btn{display:inline-block;padding:8px 10px;border-radius:10px;text-decoration:none}
        .btn-primary{background:var(--primary);color:#fff}
        .btn-gray{background:#1f2937;color:#e2e8f0}
        .badge{padding:2px 8px;border-radius:999px;background:#1f2937}
        input,select,textarea{width:100%;padding:10px;border-radius:10px;border:1px solid #334155;background:#0b1220;color:#e2e8f0}
        .grid{display:grid;gap:12px}
        .grid-2{grid-template-columns:1fr 1fr}
        .lang-tabs{display:flex;gap:6px;margin:8px 0 12px}
        .lang-tabs a{padding:6px 10px;border-radius:8px;background:#1f2937;color:#e2e8f0;text-decoration:none}
        .lang-tabs a.active{background:var(--primary)}
    </style>

    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.tinymce) return;
            tinymce.init({
                selector: 'textarea.rte',           // подключаемся только к тем полям, где нужна разметка
                height: 420,
                menubar: true,
                promotion: false,
                skin: 'oxide-dark',
                content_css: 'dark',
                language: 'ru',
                language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@24.6.1/langs6/ru.js',
                plugins: 'advlist autolink lists link image charmap preview anchor ' +
                    'searchreplace visualblocks code fullscreen insertdatetime media table ' +
                    'emoticons help wordcount codesample hr',
                toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline forecolor backcolor | ' +
                    'alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ' +
                    'link image media table hr | removeformat | code fullscreen',
                font_family_formats:
                    'System=system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;' +
                    'Georgia=Georgia, serif; Times New Roman=Times New Roman, Times, serif;' +
                    'Inter=Inter, sans-serif; Montserrat=Montserrat, sans-serif; Playfair Display=Playfair Display, serif;',
                fontsize_formats: '12px 14px 16px 18px 20px 24px 28px 32px 36px',
                // Загрузка картинок на ваш сервер
                images_upload_url: '/admin/upload_image.php',
                automatic_uploads: true,
                file_picker_types: 'image',
                convert_urls: false, relative_urls: false, remove_script_host: false,
                valid_elements:
                    'a[href|target=_blank],strong/b,em/i,u,br,span[style|class],p[class|style],h1,h2,h3,h4,h5,h6,'+
                    'ul,ol,li,blockquote,hr,img[src|alt|width|height|style],table[border|cellpadding|cellspacing|class|style],'+
                    'thead,tbody,tr,th,td,code,pre,div[style|class]',
                content_style: 'img{max-width:100%;height:auto;}'
            });
        });
    </script>

</head><body>
<div class="nav">
    <a href="/admin/index.php"><strong>BM Admin</strong></a>
    <a href="/admin/directions.php">Направления</a>
    <a href="/admin/materials.php">Материалы</a>
    <a href="/admin/translations.php">Переводы</a>
    <!--<a href="/admin/pages.php">Страницы</a>-->
    <span style="flex:1"></span>
    <a class="btn btn-gray" href="/admin/logout.php">Выйти</a>
</div>
<div class="container">
