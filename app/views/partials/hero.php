<?php
$facts = [
    ['iOS + Android', 'Tek ekip, iki platform'],
    ['Swift · Kotlin', 'Native performans'],
    ['Tasarımdan yayına', 'Uçtan uca süreç'],
];
?>
<section class="hero dark">
  <div class="container grid">
    <div class="copy">
      <h1><span class="eyebrow">Mobil uygulama geliştirme · iOS ve Android</span> Fikrinizi App Store'a ve Google Play'e taşıyoruz.</h1>
      <p class="lead">Apptmosphere, İstanbul merkezli bir mobil uygulama geliştirme stüdyosudur. iOS ve Android için hızlı, sade ve uzun ömürlü native uygulamalar tasarlıyor, geliştiriyor ve mağazada yayına alıyoruz.</p>
      <div class="cta">
        <a href="/iletisim" class="btn btn-primary">Projenizi anlatın</a>
        <a href="/projeler" class="btn btn-ghost">Projelere göz atın</a>
      </div>
      <dl class="facts">
        <?php foreach ($facts as [$value, $label]): ?>
          <div>
            <dt><?= e($value) ?></dt>
            <dd><?= e($label) ?></dd>
          </div>
        <?php endforeach ?>
      </dl>
    </div>

    <div class="visual" aria-hidden="true">
      <div class="orbit"></div>
      <div class="phone">
        <div class="notch"></div>
        <div class="screen">
          <div class="app-top">
            <?= logo(28, '#0f1115') ?>
            <span>Günaydın</span>
          </div>
          <div class="card big">
            <small>Bu hafta</small>
            <strong>12.480 adım</strong>
            <div class="bars">
              <?php foreach ([40, 62, 48, 80, 70, 92, 58] as $i => $h): ?>
                <i style="height: <?= $h ?>%"<?= $i === 5 ? ' class="on"' : '' ?>></i>
              <?php endforeach ?>
            </div>
          </div>
          <div class="row">
            <div class="card"><small>Su</small><strong>1,8 L</strong></div>
            <div class="card"><small>Uyku</small><strong>7 sa 20 dk</strong></div>
          </div>
          <div class="card list">
            <span><b></b>Sabah yürüyüşü</span>
            <span><b class="done"></b>Esneme · 10 dk</span>
            <span><b></b>Akşam okuma</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
