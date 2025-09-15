<?php
// --- Session ---
if (session_status() !== PHP_SESSION_ACTIVE) {
    if (!headers_sent()) {
        session_start();
    }
}

// --- Config (один раз) ---
if (!isset($GLOBALS['cfg']) || !is_array($GLOBALS['cfg'])) {
    $GLOBALS['cfg'] = require __DIR__ . '/config.php';
}
$cfg = $GLOBALS['cfg'];

// --- Libs ---
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/upload.php';
// если у вас уже есть собственная i18n-библиотека, она не помешает
// require_once __DIR__ . '/lib/i18n.php';


// ---------- I18N helpers ----------

// Текущий язык: ?lang=uz|ru|en -> сессия -> cookie -> default
if (!function_exists('current_lang')) {
    function current_lang(): string {
        global $cfg;
        $allowed = $cfg['allowed_langs'] ?? ['uz','ru','en'];
        $default = $cfg['default_lang']  ?? 'uz';

        // смена языка через параметр
        if (!empty($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
            $_SESSION['lang'] = $_GET['lang'];
            if (!headers_sent()) {
                setcookie('lang', $_GET['lang'], time() + 60*60*24*180, '/');
            }
        }

        return $_SESSION['lang'] ?? ($_COOKIE['lang'] ?? $default);
    }
}

/**
 * t('menu.home', [], null, 'menu')
 * @param string      $key   - ключ перевода
 * @param array       $vars  - плейсхолдеры {name}
 * @param string|null $lang  - язык; если null — current_lang()
 * @param string      $group - группа (namespace)
 */
if (!function_exists('t')) {
    function t(string $key, array $vars = [], ?string $lang = null, string $group = 'site'): string {
        global $cfg;
        $lang    = $lang ?: current_lang();
        $defLang = $cfg['default_lang'] ?? 'uz';

        static $cache = []; // кеш в памяти на запрос
        $bucket = $group.'|'.$lang;

        if (!isset($cache[$bucket])) {
            $st = db()->prepare("SELECT `key`, `value`
                                 FROM ui_translations
                                 WHERE lang_code = ? AND `group` = ?");
            $st->execute([$lang, $group]);
            $cache[$bucket] = $st->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
        }

        $val = $cache[$bucket][$key] ?? null;

        // Фоллбек на язык по умолчанию
        if ($val === null && $lang !== $defLang) {
            $st = db()->prepare("SELECT `value`
                                 FROM ui_translations
                                 WHERE lang_code = ? AND `group` = ? AND `key` = ?");
            $st->execute([$defLang, $group, $key]);
            $val = $st->fetchColumn() ?: null;
        }

        // Автосоздание пустых ключей (опционально)
        if ($val === null) {
            if (!empty($cfg['i18n_autocreate'])) {
                $ins = db()->prepare("INSERT IGNORE INTO ui_translations(`group`,`key`,`lang_code`,`value`)
                                      VALUES(?,?,?,?)");
                $ins->execute([$group, $key, $lang, '']);
            }
            $val = $key; // последний фоллбек — сам ключ
        }

        // Подстановка плейсхолдеров {var}
        if ($vars) {
            $val = preg_replace_callback('/{(\w+)}/', static function($m) use ($vars) {
                return array_key_exists($m[1], $vars) ? (string)$vars[$m[1]] : $m[0];
            }, $val);
        }

        return $val;
    }
}

// --- Экспорт текущего языка (удобно использовать как $lang) ---
$GLOBALS['lang'] = current_lang();
