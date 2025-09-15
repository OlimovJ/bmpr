<?php
function current_lang(): string {
    $cfg = require __DIR__ . '/../config.php';
    $allowed = $cfg['allowed_langs'];
    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    return $_SESSION['lang'] ?? $cfg['default_lang'];
}

/** Возвращает перевод записи из *_translations по lang, с фоллбеком на default_lang */
function pick_translation(array $rowsByLang, string $lang, string $default): ?array {
    if (isset($rowsByLang[$lang])) return $rowsByLang[$lang];
    if (isset($rowsByLang[$default])) return $rowsByLang[$default];
    return $rowsByLang[array_key_first($rowsByLang)] ?? null;
}
