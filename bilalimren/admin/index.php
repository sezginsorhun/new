<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';

$page = (string)($_GET['p'] ?? 'dashboard');
$method = $_SERVER['REQUEST_METHOD'];

/* ================= GİRİŞ / ÇIKIŞ ================= */
if ($page === 'login') {
    $error = '';
    if ($method === 'POST') {
        check_csrf();
        $a = auth();
        if (too_many_attempts()) {
            $error = 'Çok fazla hatalı deneme. 15 dakika sonra tekrar deneyin.';
        } elseif (!empty($a['hash']) && password_verify((string)($_POST['password'] ?? ''), $a['hash'])) {
            record_attempt(true);
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            $_SESSION['ua'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
            $_SESSION['ver'] = $a['version'] ?? '';
            if (!empty($a['must_change'])) { flash('Güvenliğiniz için lütfen şifrenizi değiştirin.', 'warn'); redirect('p=password'); }
            redirect();
        } else {
            record_attempt(false);
            usleep(400000);
            $error = 'Şifre hatalı.';
        }
    }
    $title = 'Giriş';
    require __DIR__ . '/views/login.php';
    exit;
}

if (!logged_in()) redirect('p=login');

if ($page === 'logout' && $method === 'POST') {
    check_csrf();
    $_SESSION = [];
    session_destroy();
    redirect('p=login');
}

$c = content();

/* ================= YEDEK İNDİR ================= */
if ($page === 'backup') {
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="bilalimren-icerik-' . date('Y-m-d') . '.json"');
    readfile(CONTENT_FILE);
    exit;
}

/* ================= PROJELER: sıralama, görünürlük, silme ================= */
if ($page === 'dashboard' && $method === 'POST') {
    check_csrf();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'order') {
        $order = array_values(array_filter((array)($_POST['order'] ?? []), 'is_string'));
        $byId = [];
        foreach ($c['projects'] as $p) $byId[$p['id']] = $p;
        $new = [];
        foreach ($order as $id) if (isset($byId[$id])) { $new[] = $byId[$id]; unset($byId[$id]); }
        $c['projects'] = array_merge($new, array_values($byId));
        save_content($c) ? flash('Sıralama kaydedildi.') : flash('Kaydedilemedi: data klasörü yazılabilir mi?', 'err');
    } elseif ($action === 'toggle' || $action === 'delete') {
        $id = (string)($_POST['id'] ?? '');
        foreach ($c['projects'] as $i => $p) {
            if ($p['id'] !== $id) continue;
            if ($action === 'toggle') {
                $c['projects'][$i]['visible'] = empty($p['visible']);
                save_content($c);
                flash($c['projects'][$i]['visible'] ? '“' . $p['title'] . '” yayında.' : '“' . $p['title'] . '” gizlendi.');
            } else {
                $files = array_merge([$p['cover'] ?? '', $p['video_poster'] ?? ''], array_column($p['images'] ?? [], 'file'));
                array_splice($c['projects'], $i, 1);
                save_content($c);
                cleanup_files($files, $c);
                flash('“' . $p['title'] . '” silindi.');
            }
            break;
        }
    }
    redirect();
}

/* ================= PROJE DÜZENLE / YENİ ================= */
if ($page === 'project') {
    $id = (string)($_GET['id'] ?? '');
    $idx = null;
    foreach ($c['projects'] as $i => $p) if ($p['id'] === $id) $idx = $i;
    $project = $idx !== null ? $c['projects'][$idx] : [
        'id' => '', 'slug' => '', 'title' => '', 'year' => date('Y'), 'place' => '', 'context' => '', 'summary' => '',
        'cover' => '', 'video' => '', 'video_title' => '', 'video_poster' => '', 'visible' => true, 'images' => [],
    ];

    if ($method === 'POST') {
        check_csrf();
        $errors = [];
        $old = array_column($project['images'] ?? [], 'file');
        $p = $project;
        $p['title'] = clean($_POST['title'] ?? '', 200);
        $p['year'] = clean($_POST['year'] ?? '', 40);
        $p['place'] = clean($_POST['place'] ?? '', 200);
        $p['context'] = clean($_POST['context'] ?? '', 300);
        $p['summary'] = clean($_POST['summary'] ?? '', 8000);
        $p['video'] = clean($_POST['video'] ?? '', 300);
        $p['video_title'] = clean($_POST['video_title'] ?? '', 300);
        $p['visible'] = !empty($_POST['visible']);
        if ($p['title'] === '') $errors[] = 'Başlık boş olamaz.';
        if ($p['video'] !== '' && youtube_id($p['video']) === '') $errors[] = 'Video adresi geçerli bir YouTube linki değil.';

        // Adres (slug): boşsa başlıktan üret, benzersiz olsun
        $slug = slugify(clean($_POST['slug'] ?? '', 120) ?: $p['title']);
        $taken = array_column(array_filter($c['projects'], fn($q) => $q['id'] !== $p['id']), 'slug');
        $s = $slug; $n = 2;
        while (in_array($s, $taken, true)) $s = $slug . '-' . $n++;
        $p['slug'] = $s;

        // Mevcut görseller (formdaki sıra korunur)
        $imgs = [];
        foreach ((array)($_POST['images'] ?? []) as $row) {
            $file = basename((string)($row['file'] ?? ''));
            if ($file === '' || !in_array($file, $old, true) || !empty($row['delete'])) continue;
            $imgs[] = ['file' => $file, 'caption' => clean($row['caption'] ?? '', 500), 'size' => in_array($row['size'] ?? '', ['full', 'half', 'third', 'quarter'], true) ? $row['size'] : 'full'];
        }
        // Yeni yüklenenler sona eklenir
        $newSize = in_array($_POST['new_size'] ?? '', ['full', 'half', 'third', 'quarter'], true) ? $_POST['new_size'] : 'half';
        foreach (files_list('new_images') as $f) {
            $err = '';
            $file = store_upload($f, $err);
            if ($file) $imgs[] = ['file' => $file, 'caption' => '', 'size' => $newSize];
            elseif ($err) $errors[] = $err;
        }
        $p['images'] = $imgs;
        $files = array_column($imgs, 'file');

        $cover = basename((string)($_POST['cover'] ?? ''));
        $p['cover'] = in_array($cover, $files, true) ? $cover : ($files[0] ?? '');
        $poster = basename((string)($_POST['video_poster'] ?? ''));
        $p['video_poster'] = in_array($poster, $files, true) ? $poster : '';

        if ($p['title'] !== '') {
            if ($idx === null) {
                $p['id'] = 'p' . bin2hex(random_bytes(4));
                array_unshift($c['projects'], $p);
            } else {
                $c['projects'][$idx] = $p;
            }
            if (save_content($c)) {
                cleanup_files(array_diff($old, $files), $c);
                flash('Proje kaydedildi.');
                foreach ($errors as $er) flash($er, 'err');
                redirect('p=project&id=' . urlencode($p['id']));
            }
            $errors[] = 'Kaydedilemedi: data klasörü yazılabilir mi?';
        }
        $project = $p;
        foreach ($errors as $er) flash($er, 'err');
    }
    $title = $project['id'] ? $project['title'] : 'Yeni proje';
    require __DIR__ . '/views/project.php';
    exit;
}

/* ================= INFO SAYFASI ================= */
if ($page === 'info') {
    if ($method === 'POST') {
        check_csrf();
        $info = $c['info'] ?? [];
        $oldPortrait = $info['portrait'] ?? '';
        $info['heading'] = clean($_POST['heading'] ?? '', 200);
        $info['bio'] = clean($_POST['bio'] ?? '', 10000);
        $info['portrait_caption'] = clean($_POST['portrait_caption'] ?? '', 300);
        $sections = [];
        foreach ((array)($_POST['sections'] ?? []) as $s) {
            if (!empty($s['delete'])) continue;
            $t = clean($s['title'] ?? '', 200); $b = clean($s['body'] ?? '', 8000);
            if ($t !== '' || $b !== '') $sections[] = ['title' => $t, 'body' => $b];
        }
        $info['sections'] = $sections;
        $err = '';
        $f = files_list('portrait');
        if ($f && ($new = store_upload($f[0], $err))) $info['portrait'] = $new;
        if (!empty($_POST['remove_portrait']) && empty($new)) $info['portrait'] = '';
        if ($err) flash($err, 'err');
        $c['info'] = $info;
        if (save_content($c)) {
            if ($oldPortrait && $oldPortrait !== ($info['portrait'] ?? '')) cleanup_files([$oldPortrait], $c);
            flash('Info sayfası kaydedildi.');
        } else flash('Kaydedilemedi.', 'err');
        redirect('p=info');
    }
    $info = $c['info'] ?? [];
    $title = 'Info sayfası';
    require __DIR__ . '/views/info.php';
    exit;
}

/* ================= SİTE AYARLARI ================= */
if ($page === 'settings') {
    $fields = ['title' => 200, 'tagline' => 200, 'intro' => 1000, 'hero_caption' => 300, 'meta_description' => 300, 'email' => 200,
               'instagram' => 100, 'location' => 300, 'location_label' => 60, 'nav_work' => 40, 'nav_index' => 40, 'nav_info' => 40, 'lang' => 5];
    if ($method === 'POST') {
        check_csrf();
        $site = $c['site'] ?? [];
        $oldHero = $site['hero_image'] ?? '';
        foreach ($fields as $k => $max) $site[$k] = clean($_POST[$k] ?? '', $max);
        $site['instagram'] = ltrim($site['instagram'], '@');
        if ($site['email'] !== '' && !filter_var($site['email'], FILTER_VALIDATE_EMAIL)) { flash('E-posta adresi geçersiz, eski değer korundu.', 'err'); $site['email'] = $c['site']['email'] ?? ''; }
        $err = '';
        $f = files_list('hero');
        if ($f && ($new = store_upload($f[0], $err))) $site['hero_image'] = $new;
        if (!empty($_POST['remove_hero']) && empty($new)) $site['hero_image'] = '';
        if ($err) flash($err, 'err');
        $c['site'] = $site;
        if (save_content($c)) {
            if ($oldHero && $oldHero !== ($site['hero_image'] ?? '')) cleanup_files([$oldHero], $c);
            flash('Ayarlar kaydedildi.');
        } else flash('Kaydedilemedi.', 'err');
        redirect('p=settings');
    }
    $site = $c['site'] ?? [];
    $title = 'Site ayarları';
    require __DIR__ . '/views/settings.php';
    exit;
}

/* ================= ŞİFRE ================= */
if ($page === 'password') {
    if ($method === 'POST') {
        check_csrf();
        $a = auth();
        $cur = (string)($_POST['current'] ?? ''); $new = (string)($_POST['new'] ?? ''); $rep = (string)($_POST['repeat'] ?? '');
        if (!password_verify($cur, $a['hash'] ?? '')) flash('Mevcut şifre hatalı.', 'err');
        elseif (mb_strlen($new) < 10) flash('Yeni şifre en az 10 karakter olmalı.', 'err');
        elseif ($new !== $rep) flash('Yeni şifreler birbiriyle aynı değil.', 'err');
        else {
            $a['hash'] = password_hash($new, PASSWORD_DEFAULT);
            $a['must_change'] = false;
            $a['version'] = bin2hex(random_bytes(8)); // diğer tüm oturumları kapatır
            save_auth($a);
            $_SESSION['ver'] = $a['version'];
            session_regenerate_id(true);
            flash('Şifre değiştirildi.');
            redirect();
        }
        redirect('p=password');
    }
    $title = 'Şifre değiştir';
    require __DIR__ . '/views/password.php';
    exit;
}

/* ================= ANA PANEL ================= */
$title = 'Projeler';
require __DIR__ . '/views/dashboard.php';
