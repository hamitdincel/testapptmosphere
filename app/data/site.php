<?php

// Sitenin genel bilgileri. Alan adı değişirse 'url' değerini güncelleyin
// ya da sunucuda SITE_URL ortam değişkenini tanımlayın.
return [
    'url' => rtrim(getenv('SITE_URL') ?: 'https://apptmosphere.com', '/'),
    'name' => 'Apptmosphere',
    'legalName' => 'Apptmosphere',
    'email' => 'hello@apptmosphere.com',
    'city' => 'İstanbul',
    'country' => 'TR',
    'locale' => 'tr_TR',
    'themeColor' => '#0f1115',
    'logo' => '/icon-512.png',
    'ogImage' => '/og-image.png',
    // Sosyal medya profilleri (Google bilgi paneli için). Varsa ekleyin.
    'sameAs' => [
        // 'https://www.linkedin.com/company/apptmosphere',
        // 'https://www.instagram.com/apptmosphere',
    ],
];
