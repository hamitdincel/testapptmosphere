<?php

declare(strict_types=1);

// İletişim formu: doğrulama, istek sınırı ve kayıt.
// Mesajlar storage/messages.json dosyasına eklenir.

const CONTACT_BUDGETS = [
    '<50k' => '50.000 ₺ altı',
    '50-150k' => '50.000 – 150.000 ₺',
    '150-300k' => '150.000 – 300.000 ₺',
    '300k+' => '300.000 ₺ üzeri',
    'belirsiz' => 'Henüz bilmiyorum',
];

const CONTACT_RATE_LIMIT = 5;      // istek
const CONTACT_RATE_WINDOW = 60;    // saniye

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** IP başına dakikada 5 mesaj. Dosya kilidiyle eşzamanlı isteklerde de doğru sayar. */
function contact_rate_limited(string $ip): bool
{
    if (!is_dir(STORAGE_DIR)) mkdir(STORAGE_DIR, 0775, true);
    $fh = fopen(STORAGE_DIR . '/ratelimit.json', 'c+');
    if (!$fh) return false;
    flock($fh, LOCK_EX);
    $hits = json_decode(stream_get_contents($fh) ?: '{}', true) ?: [];
    $now = time();
    foreach ($hits as $k => $times) {
        $hits[$k] = array_values(array_filter($times, fn ($t) => $now - $t < CONTACT_RATE_WINDOW));
        if (!$hits[$k]) unset($hits[$k]);
    }
    $key = hash('sha256', $ip);
    $hits[$key][] = $now;
    $limited = count($hits[$key]) > CONTACT_RATE_LIMIT;
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($hits));
    flock($fh, LOCK_UN);
    fclose($fh);
    return $limited;
}

/** Alan hatalarını döndürür; boş dizi = geçerli */
function contact_validate(array $in): array
{
    $errors = [];
    $name = trim((string) ($in['name'] ?? ''));
    $email = trim((string) ($in['email'] ?? ''));
    $budget = (string) ($in['budget'] ?? '');
    $message = trim((string) ($in['message'] ?? ''));

    if (mb_strlen($name) < 2) $errors['name'] = 'Adınızı yazın.';
    if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/u', $email)) $errors['email'] = 'Geçerli bir e-posta adresi yazın.';
    if ($budget !== '' && !array_key_exists($budget, CONTACT_BUDGETS)) $errors['budget'] = 'Geçersiz bütçe seçimi.';
    if (mb_strlen($message) < 10) $errors['message'] = 'Projenizi en az birkaç cümleyle anlatın.';
    return $errors;
}

function contact_save(array $in): bool
{
    $entry = [
        'name' => mb_substr(trim((string) $in['name']), 0, 120),
        'email' => mb_substr(trim((string) $in['email']), 0, 200),
        'budget' => ($in['budget'] ?? '') ?: 'belirsiz',
        'message' => mb_substr(trim((string) $in['message']), 0, 4000),
        'createdAt' => gmdate('Y-m-d\TH:i:s\Z'),
    ];
    if (!is_dir(STORAGE_DIR)) mkdir(STORAGE_DIR, 0775, true);
    $fh = fopen(STORAGE_DIR . '/messages.json', 'c+');
    if (!$fh) return false;
    flock($fh, LOCK_EX);
    $list = json_decode(stream_get_contents($fh) ?: '[]', true) ?: [];
    $list[] = $entry;
    ftruncate($fh, 0);
    rewind($fh);
    $ok = fwrite($fh, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !== false;
    flock($fh, LOCK_UN);
    fclose($fh);
    return $ok;
}

/**
 * Formu işler. Dönüş: ['ok' => bool, 'status' => int, 'errors' => [], 'error' => string]
 */
function contact_handle(array $in): array
{
    if (contact_rate_limited(client_ip())) {
        return ['ok' => false, 'status' => 429, 'errors' => [], 'error' => 'Çok fazla istek gönderdiniz, bir dakika sonra tekrar deneyin.'];
    }
    if (!empty($in['website'])) {
        return ['ok' => true, 'status' => 200, 'errors' => [], 'error' => '']; // bal küpü alanı: botlar doldurur
    }
    $errors = contact_validate($in);
    if ($errors) {
        return ['ok' => false, 'status' => 400, 'errors' => $errors, 'error' => ''];
    }
    if (!contact_save($in)) {
        error_log('Mesaj kaydedilemedi');
        return ['ok' => false, 'status' => 500, 'errors' => [], 'error' => 'Mesaj kaydedilemedi, lütfen tekrar deneyin.'];
    }
    return ['ok' => true, 'status' => 200, 'errors' => [], 'error' => ''];
}

// --- Oturum, CSRF ve tek seferlik mesajlar (yalnızca iletişim sayfasında) ---

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('appt_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (($_SERVER['HTTPS'] ?? '') && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_session();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_valid(?string $token): bool
{
    start_session();
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function flash_set(string $key, mixed $value): void
{
    start_session();
    $_SESSION['flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    start_session();
    $value = $_SESSION['flash'][$key] ?? $default;
    unset($_SESSION['flash'][$key]);
    return $value;
}
