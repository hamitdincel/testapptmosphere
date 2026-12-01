<?php

declare(strict_types=1);

// Her sayfanın başlık, açıklama, canonical ve yapısal veri (JSON-LD) bilgileri

function org_id(): string { return site('url') . '/#organization'; }
function website_id(): string { return site('url') . '/#website'; }

function schema_organization(): array
{
    $org = [
        '@type' => 'ProfessionalService',
        '@id' => org_id(),
        'name' => site('name'),
        'legalName' => site('legalName'),
        'url' => abs_url('/'),
        'logo' => ['@type' => 'ImageObject', 'url' => abs_url(site('logo')), 'width' => 512, 'height' => 512],
        'image' => abs_url(site('ogImage')),
        'email' => site('email'),
        'description' => 'Apptmosphere, iOS ve Android için uçtan uca mobil uygulama tasarlayan ve geliştiren bir yazılım stüdyosudur.',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => site('city'), 'addressCountry' => site('country')],
        'areaServed' => ['@type' => 'Country', 'name' => 'Türkiye'],
        'knowsAbout' => ['Mobil uygulama geliştirme', 'iOS uygulama geliştirme', 'Android uygulama geliştirme', 'Swift', 'SwiftUI', 'Kotlin', 'Jetpack Compose', 'UI/UX tasarım'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Mobil uygulama hizmetleri',
            'itemListElement' => array_map(fn ($s) => [
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $s['name'], 'url' => abs_url('/' . $s['slug'])],
            ], data('services')),
        ],
    ];
    if (site('sameAs')) $org['sameAs'] = site('sameAs');
    return $org;
}

function schema_breadcrumb(array $items): array
{
    $list = [];
    foreach ($items as $i => [$name, $path]) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url($path)];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

function schema_faq(array $faqs, string $path): array
{
    return [
        '@type' => 'FAQPage',
        '@id' => abs_url($path) . '#sss',
        'mainEntity' => array_map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ], $faqs),
    ];
}

function seo_home(): array
{
    return [
        'path' => '/',
        'title' => 'Mobil Uygulama Geliştirme | iOS ve Android | Apptmosphere',
        'description' => 'İstanbul merkezli mobil uygulama geliştirme şirketi. iOS ve Android için native uygulama tasarımı, geliştirme ve App Store / Google Play yayını. İlk görüşme ücretsiz.',
        'schema' => [
            schema_organization(),
            [
                '@type' => 'WebSite',
                '@id' => website_id(),
                'url' => abs_url('/'),
                'name' => site('name'),
                'inLanguage' => 'tr-TR',
                'publisher' => ['@id' => org_id()],
            ],
            [
                '@type' => 'WebPage',
                '@id' => abs_url('/') . '#webpage',
                'url' => abs_url('/'),
                'name' => 'Mobil Uygulama Geliştirme | iOS ve Android',
                'isPartOf' => ['@id' => website_id()],
                'about' => ['@id' => org_id()],
                'inLanguage' => 'tr-TR',
            ],
        ],
    ];
}

function seo_page(string $key): array
{
    $p = data('pages')[$key];
    $type = ['hizmetler' => 'CollectionPage', 'projeler' => 'CollectionPage', 'iletisim' => 'ContactPage'][$key] ?? 'WebPage';
    $schema = [
        schema_organization(),
        [
            '@type' => $type,
            '@id' => abs_url($p['path']) . '#webpage',
            'url' => abs_url($p['path']),
            'name' => $p['metaTitle'],
            'description' => $p['metaDescription'],
            'isPartOf' => ['@id' => website_id()],
            'about' => ['@id' => org_id()],
            'inLanguage' => 'tr-TR',
        ],
        schema_breadcrumb([['Ana sayfa', '/'], [$p['name'], $p['path']]]),
    ];
    if ($key === 'sss') $schema[] = schema_faq(data('faqs'), $p['path']);
    return ['path' => $p['path'], 'title' => $p['metaTitle'], 'description' => $p['metaDescription'], 'schema' => $schema];
}

function seo_service(array $s): array
{
    $path = '/' . $s['slug'];
    return [
        'path' => $path,
        'title' => $s['metaTitle'],
        'description' => $s['metaDescription'],
        'schema' => [
            schema_organization(),
            [
                '@type' => 'Service',
                '@id' => abs_url($path) . '#service',
                'name' => $s['name'],
                'serviceType' => $s['name'],
                'description' => $s['metaDescription'],
                'url' => abs_url($path),
                'provider' => ['@id' => org_id()],
                'areaServed' => ['@type' => 'Country', 'name' => 'Türkiye'],
                'inLanguage' => 'tr-TR',
            ],
            schema_breadcrumb([['Ana sayfa', '/'], ['Hizmetler', '/hizmetler'], [$s['name'], $path]]),
            schema_faq($s['faqs'], $path),
        ],
    ];
}

function seo_not_found(): array
{
    return [
        'path' => null,
        'title' => 'Sayfa bulunamadı | Apptmosphere',
        'description' => 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.',
        'noindex' => true,
        'schema' => [],
    ];
}

/** <head> içine yazılan etiketler */
function render_head(array $seo): string
{
    $url = $seo['path'] !== null ? abs_url($seo['path']) : null;
    $img = abs_url(site('ogImage'));
    $robots = !empty($seo['noindex'])
        ? 'noindex, follow'
        : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $t = e($seo['title']);
    $d = e($seo['description']);

    $tags = [
        "<title>$t</title>",
        "<meta name=\"description\" content=\"$d\" />",
        "<meta name=\"robots\" content=\"$robots\" />",
    ];
    if ($url) {
        $tags[] = "<link rel=\"canonical\" href=\"$url\" />";
        $tags[] = "<link rel=\"alternate\" hreflang=\"tr-TR\" href=\"$url\" />";
        $tags[] = "<link rel=\"alternate\" hreflang=\"x-default\" href=\"$url\" />";
    }
    $tags[] = '<meta property="og:type" content="website" />';
    $tags[] = '<meta property="og:site_name" content="' . e(site('name')) . '" />';
    $tags[] = '<meta property="og:locale" content="' . site('locale') . '" />';
    $tags[] = "<meta property=\"og:title\" content=\"$t\" />";
    $tags[] = "<meta property=\"og:description\" content=\"$d\" />";
    if ($url) $tags[] = "<meta property=\"og:url\" content=\"$url\" />";
    $tags[] = "<meta property=\"og:image\" content=\"$img\" />";
    $tags[] = '<meta property="og:image:width" content="1200" />';
    $tags[] = '<meta property="og:image:height" content="630" />';
    $tags[] = '<meta property="og:image:alt" content="Apptmosphere – iOS ve Android mobil uygulama geliştirme" />';
    $tags[] = '<meta name="twitter:card" content="summary_large_image" />';
    $tags[] = "<meta name=\"twitter:title\" content=\"$t\" />";
    $tags[] = "<meta name=\"twitter:description\" content=\"$d\" />";
    $tags[] = "<meta name=\"twitter:image\" content=\"$img\" />";

    if ($seo['schema']) {
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => $seo['schema']],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
        );
        $tags[] = "<script type=\"application/ld+json\">$json</script>";
    }
    return implode("\n    ", $tags);
}

/** sitemap.xml'e girecek adresler */
function sitemap_paths(): array
{
    return array_merge(
        ['/'],
        array_column(data('pages'), 'path'),
        array_map(fn ($s) => '/' . $s['slug'], data('services'))
    );
}

function render_sitemap(): string
{
    // Son değişiklik tarihi: içerik dosyalarının en yenisi
    $mtime = max(array_map('filemtime', glob(APP_DIR . '/{data,views/pages,views/partials}/*.php', GLOB_BRACE)));
    $lastmod = date('Y-m-d', $mtime);
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach (sitemap_paths() as $p) {
        $xml .= "  <url>\n    <loc>" . e(abs_url($p)) . "</loc>\n    <lastmod>$lastmod</lastmod>\n  </url>\n";
    }
    return $xml . "</urlset>\n";
}

function render_robots(): string
{
    return "User-agent: *\nAllow: /\nDisallow: /api/\n\nSitemap: " . abs_url('/sitemap.xml') . "\n";
}
