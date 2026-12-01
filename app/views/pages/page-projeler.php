<?php /** @var array $p */
partial('page-hero', ['crumbs' => [['Ana sayfa', '/'], [$p['name']]], 'title' => $p['h1'], 'lead' => $p['lead']]);
partial('work', ['head' => false]);
partial('cta-band');
