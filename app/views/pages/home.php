<?php
partial('hero');
partial('services', ['more' => ['to' => '/hizmetler', 'label' => 'Tüm hizmetlerimiz']]);
partial('work', ['limit' => 2, 'filterable' => false, 'more' => ['to' => '/projeler', 'label' => 'Tüm projeler']]);
partial('process', ['more' => ['to' => '/surec', 'label' => 'Sürecin ayrıntıları']]);
partial('faq', [
    'faqs' => array_slice(data('faqs'), 0, 3),
    'title' => 'Mobil uygulama geliştirme hakkında sık sorulan sorular',
    'more' => ['to' => '/sss', 'label' => 'Tüm sorular'],
]);
partial('cta-band');
