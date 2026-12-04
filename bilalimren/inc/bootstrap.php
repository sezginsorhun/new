<?php
/**
 * Ortak çekirdek: içerik okuma/yazma, yardımcı fonksiyonlar.
 * Tüm içerik data/content.json dosyasında durur; veritabanı gerekmez.
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('DATA_DIR', ROOT . '/data');
define('UPLOAD_DIR', ROOT . '/uploads');
define('CONTENT_FILE', DATA_DIR . '/content.json');

// Sitenin alan adı kökünde mi yoksa bir alt klasörde mi çalıştığını bul.
(function () {
    $doc = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $root = realpath(ROOT) ?: ROOT;
    $base = '';
    if ($doc !== '' && strpos($root, $doc) === 0) {
        $base = str_replace('\\', '/', substr($root, strlen($doc)));
    }
    define('BASE', rtrim($base, '/'));
})();

function content(): array
{
    static $c = null;
    if ($c === null) {
        $raw = @file_get_contents(CONTENT_FILE);
        $c = $raw ? json_decode($raw, true) : null;
        if (!is_array($c)) {
            $c = ['site' => [], 'info' => [], 'projects' => []];
        }
    }
    return $c;
}

/** İçeriği atomik olarak kaydeder (yarım yazılmış dosya oluşmaz) ve bir yedek tutar. */
function save_content(array $c): bool
{
    $json = json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) return false;
    if (is_file(CONTENT_FILE)) {
        @copy(CONTENT_FILE, DATA_DIR . '/content.backup.json');
    }
    $tmp = CONTENT_FILE . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false) return false;
    return rename($tmp, CONTENT_FILE);
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function setting(string $key, string $default = ''): string
{
    $v = content()['site'][$key] ?? $default;
    return is_string($v) ? $v : $default;
}

function url(string $path = ''): string
{
    return BASE . '/' . ltrim($path, '/');
}

function img_url(?string $file): string
{
    if (!$file) return '';
    return url('uploads/' . rawurlencode(basename($file)));
}

/** Görselin genişlik/yükseklik oranını döndürür (yer tutucu boşluk için). */
function img_size(?string $file): array
{
    static $cache = [];
    if (!$file) return [0, 0];
    if (!isset($cache[$file])) {
        $p = UPLOAD_DIR . '/' . basename($file);
        $s = is_file($p) ? @getimagesize($p) : false;
        $cache[$file] = $s ? [(int)$s[0], (int)$s[1]] : [0, 0];
    }
    return $cache[$file];
}

function img_tag(?string $file, string $alt = '', string $attrs = '', bool $lazy = true): string
{
    if (!$file) return '';
    [$w, $h] = img_size($file);
    $dim = $w ? sprintf(' width="%d" height="%d"', $w, $h) : '';
    $load = $lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"';
    return '<img src="' . e(img_url($file)) . '" alt="' . e($alt) . '"' . $dim . $load . ($attrs ? ' ' . $attrs : '') . '>';
}

/** Düz metni paragraflara böler; boş satır = yeni paragraf, tek satır sonu = <br>. */
function paragraphs(?string $text): string
{
    $text = trim(str_replace("\r\n", "\n", (string)$text));
    if ($text === '') return '';
    $out = '';
    foreach (preg_split("/\n\s*\n/", $text) as $p) {
        $out .= '<p>' . nl2br(e(trim($p)), false) . '</p>';
    }
    return $out;
}

function visible_projects(): array
{
    return array_values(array_filter(content()['projects'] ?? [], fn($p) => !empty($p['visible'])));
}

function find_project(string $slug): ?array
{
    foreach (content()['projects'] ?? [] as $p) {
        if (($p['slug'] ?? '') === $slug) return $p;
    }
    return null;
}

function project_url(array $p): string
{
    return url('work/' . rawurlencode($p['slug']));
}

function youtube_id(?string $u): string
{
    $u = trim((string)$u);
    if ($u === '') return '';
    if (preg_match('~^[A-Za-z0-9_-]{11}$~', $u)) return $u;
    if (preg_match('~(?:youtu\.be/|v=|/embed/|/shorts/)([A-Za-z0-9_-]{11})~', $u, $m)) return $m[1];
    return '';
}

function slugify(string $s): string
{
    $map = ['ş'=>'s','Ş'=>'s','ı'=>'i','İ'=>'i','ğ'=>'g','Ğ'=>'g','ü'=>'u','Ü'=>'u','ö'=>'o','Ö'=>'o','ç'=>'c','Ç'=>'c'];
    $s = strtr($s, $map);
    if (function_exists('iconv')) {
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        if ($t !== false) $s = $t;
    }
    $s = strtolower(preg_replace('~[^A-Za-z0-9]+~', '-', $s));
    return trim($s, '-') ?: 'projet';
}
