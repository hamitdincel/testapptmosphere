<?php /** @var array $p */
partial('page-hero', ['crumbs' => [['Ana sayfa', '/'], [$p['name']]], 'title' => $p['h1'], 'lead' => $p['lead']]);
partial('services', ['head' => false]);
partial('content-blocks', ['sections' => $p['sections']]);
partial('cta-band');
