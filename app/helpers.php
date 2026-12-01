<?php

declare(strict_types=1);

/** Veri dosyalarını bir kez yükler: data('services'), data('site') ... */
function data(string $name): array
{
    static $cache = [];
    return $cache[$name] ??= require APP_DIR . "/data/$name.php";
}

function site(string $key): mixed
{
    return data('site')[$key];
}

/** HTML çıktısı için kaçış */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Mutlak adres: abs_url('/hizmetler') → https://alanadi.com/hizmetler */
function abs_url(string $path): string
{
    return site('url') . $path;
}

/** Önbellek kırıcı sürüm numarasıyla statik dosya yolu */
function asset(string $path): string
{
    $file = PUBLIC_DIR . $path;
    return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function service_by_slug(string $slug): ?array
{
    foreach (data('services') as $s) {
        if ($s['slug'] === $slug) return $s;
    }
    return null;
}

/** Şu an açık olan sayfanın yolu (menüde aktif link için) */
function current_path(): string
{
    return $GLOBALS['currentPath'] ?? '/';
}

/** Menü linki: aktif sayfada class ve aria-current ekler */
function nav_link(string $path, string $label, string $class = ''): string
{
    $active = current_path() === $path;
    $classes = trim($class . ($active ? ' active' : ''));
    return '<a href="' . e($path) . '"' . ($classes ? ' class="' . $classes . '"' : '') . ($active ? ' aria-current="page"' : '') . '>' . e($label) . '</a>';
}

/** Bir bölüm/parça şablonunu değişkenlerle çizer */
function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require APP_DIR . "/views/partials/$name.php";
}

/** Sayfa şablonunu düzen (layout) içinde çizip gönderir */
function render(string $page, array $seo, array $vars = [], int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    if (!headers_sent() && session_status() !== PHP_SESSION_ACTIVE) {
        header('Cache-Control: no-cache');
    }
    ob_start();
    (function () use ($page, $vars) {
        extract($vars, EXTR_SKIP);
        require APP_DIR . "/views/pages/$page.php";
    })();
    $content = ob_get_clean();
    require APP_DIR . '/views/layout.php';
    exit;
}

function redirect(string $location, int $status = 302): never
{
    header('Location: ' . $location, true, $status);
    exit;
}

function json_response(mixed $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Robots-Tag: noindex');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Logo (SVG) */
function logo(int $size = 32, string $bg = '', string $fg = '#ffffff', string $accent = '#00a86b'): string
{
    $rect = $bg ? '<rect width="100" height="100" rx="22" fill="' . e($bg) . '" />' : '';
    return <<<SVG
    <svg width="$size" height="$size" viewBox="0 0 100 100" role="img" aria-label="Apptmosphere">$rect<g transform="rotate(-14 50 60)"><path d="M18 60 A32 10 0 0 1 82 60" stroke="$accent" stroke-width="5" fill="none" /></g><path d="M25 80 L50 20 L75 80" stroke="$fg" stroke-width="12" stroke-linejoin="miter" fill="none" /><g transform="rotate(-14 50 60)"><path d="M18 60 A32 10 0 0 0 82 60" stroke="$accent" stroke-width="5" fill="none" /></g></svg>
    SVG;
}

/** "Tümünü gör" linki */
function more_link(?array $more): string
{
    if (!$more) return '';
    return '<p class="more-row"><a href="' . e($more['to']) . '" class="more-link">' . e($more['label']) . ' <span aria-hidden="true">→</span></a></p>';
}
