<?php
/** Yönetim paneli yardımcıları: oturum, CSRF, giriş denemesi sınırı, görsel yükleme. */
declare(strict_types=1);
require dirname(__DIR__) . '/inc/bootstrap.php';

define('AUTH_FILE', DATA_DIR . '/auth.json');
define('ATTEMPTS_FILE', DATA_DIR . '/login-attempts.json');
define('MAX_SIDE', 2400);       // Yüklenen görsellerin en uzun kenarı (px)
define('JPEG_QUALITY', 86);

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('bi_admin');
session_set_cookie_params(['lifetime' => 0, 'path' => BASE . '/admin', 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
session_start();

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self'; script-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self'");

function auth(): array
{
    $a = is_file(AUTH_FILE) ? json_decode((string)file_get_contents(AUTH_FILE), true) : null;
    return is_array($a) ? $a : [];
}

function save_auth(array $a): void
{
    file_put_contents(AUTH_FILE, json_encode($a, JSON_PRETTY_PRINT), LOCK_EX);
}

function logged_in(): bool
{
    return !empty($_SESSION['admin']) && ($_SESSION['ua'] ?? '') === hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '')
        && ($_SESSION['ver'] ?? '') === (auth()['version'] ?? '');
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}

function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Oturum doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.');
    }
}

function flash(?string $msg = null, string $type = 'ok')
{
    if ($msg !== null) { $_SESSION['flash'][] = [$type, $msg]; return null; }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $q = ''): never
{
    header('Location: ' . BASE . '/admin/' . ($q !== '' ? '?' . $q : ''));
    exit;
}

/* ---------- Giriş denemesi sınırı: 15 dakikada en fazla 5 hatalı deneme ---------- */
function client_key(): string
{
    return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|bi');
}

function attempts(): array
{
    $a = is_file(ATTEMPTS_FILE) ? json_decode((string)file_get_contents(ATTEMPTS_FILE), true) : [];
    $a = is_array($a) ? $a : [];
    $now = time();
    return array_filter($a, fn($r) => ($r['t'] ?? 0) > $now - 900);
}

function too_many_attempts(): bool
{
    return (attempts()[client_key()]['n'] ?? 0) >= 5;
}

function record_attempt(bool $ok): void
{
    $a = attempts();
    $k = client_key();
    if ($ok) unset($a[$k]);
    else $a[$k] = ['n' => ($a[$k]['n'] ?? 0) + 1, 't' => $a[$k]['t'] ?? time()];
    file_put_contents(ATTEMPTS_FILE, json_encode($a), LOCK_EX);
}

/* ---------- Görsel yükleme ---------- */

/** $_FILES['x'] (çoklu) dizisini tek tek dosya listesine çevirir. */
function files_list(string $field): array
{
    $f = $_FILES[$field] ?? null;
    if (!$f || !isset($f['name'])) return [];
    if (!is_array($f['name'])) return [$f];
    $out = [];
    foreach ($f['name'] as $i => $n) {
        $out[] = ['name' => $n, 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $out;
}

/** Bir görseli doğrular, gerekirse küçültür ve uploads/ klasörüne kaydeder. Dosya adını döndürür. */
function store_upload(array $f, string &$err = ''): ?string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $err = ($f['name'] ?? 'Dosya') . ': yüklenemedi' . (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? ' (dosya çok büyük)' : '') . '.';
        return null;
    }
    if (!is_uploaded_file($f['tmp_name'])) { $err = 'Geçersiz yükleme.'; return null; }
    $info = @getimagesize($f['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($types[$info[2]])) { $err = ($f['name'] ?? 'Dosya') . ': yalnızca JPG, PNG, WEBP veya GIF yüklenebilir.'; return null; }
    $ext = $types[$info[2]];
    $base = slugify(pathinfo((string)$f['name'], PATHINFO_FILENAME));
    $name = substr($base, 0, 60) . '-' . bin2hex(random_bytes(3));
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

    // GD varsa: döndürmeyi düzelt, küçült, EXIF/konum bilgisini temizle.
    if (extension_loaded('gd') && $ext !== 'gif') {
        $src = match ($ext) {
            'jpg' => @imagecreatefromjpeg($f['tmp_name']),
            'png' => @imagecreatefrompng($f['tmp_name']),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($f['tmp_name']) : false,
        };
        if ($src) {
            if ($ext === 'jpg' && function_exists('exif_read_data')) {
                $o = (int)(@exif_read_data($f['tmp_name'])['Orientation'] ?? 1);
                $deg = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
                if ($deg) { $r = imagerotate($src, $deg, 0); if ($r) { imagedestroy($src); $src = $r; } }
            }
            $w = imagesx($src); $h = imagesy($src);
            $scale = min(1, MAX_SIDE / max($w, $h));
            if ($scale < 1) {
                $nw = (int)round($w * $scale); $nh = (int)round($h * $scale);
                $dst = imagecreatetruecolor($nw, $nh);
                if ($ext !== 'jpg') { imagealphablending($dst, false); imagesavealpha($dst, true); }
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                imagedestroy($src); $src = $dst;
            }
            $file = $name . '.' . $ext;
            $path = UPLOAD_DIR . '/' . $file;
            $ok = match ($ext) {
                'jpg' => imagejpeg($src, $path, JPEG_QUALITY),
                'png' => imagepng($src, $path, 6),
                'webp' => imagewebp($src, $path, JPEG_QUALITY),
            };
            imagedestroy($src);
            if ($ok) { @chmod($path, 0644); return $file; }
        }
    }
    $file = $name . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $file)) { $err = 'Dosya kaydedilemedi (uploads klasörü yazılabilir mi?).'; return null; }
    @chmod(UPLOAD_DIR . '/' . $file, 0644);
    return $file;
}

/** İçerikte artık hiçbir yerde kullanılmayan görselleri siler. */
function cleanup_files(array $candidates, array $content): void
{
    $json = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    foreach (array_unique($candidates) as $f) {
        $f = basename((string)$f);
        if ($f === '' || str_contains($json, '"' . $f . '"')) continue;
        $p = UPLOAD_DIR . '/' . $f;
        if (is_file($p)) @unlink($p);
    }
}

function clean(?string $s, int $max = 5000): string
{
    $s = str_replace("\r\n", "\n", (string)$s);
    return mb_substr(trim($s), 0, $max);
}

function thumb(?string $file, string $class = 'thumb'): string
{
    return $file ? '<img class="' . $class . '" src="' . e(img_url($file)) . '" alt="" loading="lazy">' : '<span class="' . $class . ' empty"></span>';
}

function upload_limit(): string
{
    return ini_get('upload_max_filesize') . ' / dosya, toplam ' . ini_get('post_max_size');
}
