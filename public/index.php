<?php

declare(strict_types=1);

// Tüm istekler bu dosyaya gelir (Apache: .htaccess, Nginx: try_files, geliştirme: php -S).

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($uriPath);

// php -S geliştirme sunucusunda var olan statik dosyaları doğrudan ver
if (PHP_SAPI === 'cli-server' && $path !== '/' && !str_ends_with($path, '.php') && is_file(__DIR__ . $path)) {
    return false;
}

require dirname(__DIR__) . '/app/bootstrap.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$query = $_SERVER['QUERY_STRING'] ?? '';

// --- Tek bir URL biçimi: /index.php, .html uzantısı ve sondaki eğik çizgi 301 ile temizlenir ---
if ($method === 'GET' || $method === 'HEAD') {
    $clean = $uriPath;
    if (preg_match('#/index\.(php|html)$#', $clean)) {
        $clean = preg_replace('#index\.(php|html)$#', '', $clean);
    } elseif (str_ends_with($clean, '.html')) {
        $clean = substr($clean, 0, -5);
    }
    if (strlen($clean) > 1) $clean = rtrim($clean, '/');
    if ($clean === '') $clean = '/';
    if ($clean !== $uriPath) {
        redirect($clean . ($query !== '' ? '?' . $query : ''), 301);
    }
}

$GLOBALS['currentPath'] = $path;

// --- API ---
if (str_starts_with($path, '/api/')) {
    if ($path === '/api/health' && $method === 'GET') json_response(['ok' => true]);
    if ($path === '/api/projects' && $method === 'GET') json_response(data('projects'));
    if ($path === '/api/contact' && $method === 'POST') {
        $raw = file_get_contents('php://input', length: 20 * 1024) ?: '';
        $in = json_decode($raw, true);
        if (!is_array($in)) $in = $_POST;
        $r = contact_handle($in);
        if ($r['ok']) json_response(['ok' => true]);
        json_response($r['errors'] ? ['errors' => $r['errors']] : ['error' => $r['error']], $r['status']);
    }
    json_response(['error' => 'Bulunamadı'], 404);
}

// --- Arama motoru dosyaları ---
if ($path === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    header('Cache-Control: public, max-age=3600');
    echo render_sitemap();
    exit;
}
if ($path === '/robots.txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: public, max-age=86400');
    echo render_robots();
    exit;
}

// --- Sayfalar ---
if ($path === '/') {
    render('home', seo_home());
}

$staticPages = [
    '/hizmetler' => 'hizmetler',
    '/projeler' => 'projeler',
    '/surec' => 'surec',
    '/sss' => 'sss',
    '/iletisim' => 'iletisim',
];

if ($path === '/iletisim') {
    // Form gönderimi: doğrula, kaydet, aynı sayfaya geri yönlendir (Post/Redirect/Get)
    if ($method === 'POST') {
        if (!csrf_valid($_POST['_token'] ?? null)) {
            flash_set('error', 'Oturumunuzun süresi doldu. Lütfen formu tekrar gönderin.');
            flash_set('old', $_POST);
            redirect('/iletisim#form', 303);
        }
        $r = contact_handle($_POST);
        if ($r['ok']) {
            flash_set('sent', true);
        } else {
            flash_set('errors', $r['errors']);
            flash_set('error', $r['error']);
            flash_set('old', $_POST);
        }
        redirect('/iletisim#form', 303);
    }
    start_session();
    header('Cache-Control: no-store');
    render('page-iletisim', seo_page('iletisim'), [
        'p' => data('pages')['iletisim'],
        'form' => [
            'token' => csrf_token(),
            'sent' => flash_get('sent', false),
            'errors' => flash_get('errors', []),
            'error' => flash_get('error', ''),
            'old' => flash_get('old', []),
        ],
    ]);
}

if (isset($staticPages[$path])) {
    $key = $staticPages[$path];
    render('page-' . $key, seo_page($key), ['p' => data('pages')[$key]]);
}

if (preg_match('#^/([a-z0-9-]+)$#', $path, $m) && ($service = service_by_slug($m[1]))) {
    render('service', seo_service($service), ['s' => $service]);
}

render('404', seo_not_found(), [], 404);
