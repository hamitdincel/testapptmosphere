<?php /** @var array $p  @var array $form */
partial('page-hero', ['crumbs' => [['Ana sayfa', '/'], [$p['name']]], 'title' => $p['h1'], 'lead' => $p['lead']]);
partial('contact', ['form' => $form]);
