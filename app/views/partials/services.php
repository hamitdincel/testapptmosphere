<?php
/** @var bool $head  @var ?array $more */
$head ??= true;
$more ??= null;
$items = [
    ['title' => 'Ürün tasarımı', 'to' => '/mobil-uygulama-tasarimi', 'text' => 'Kullanıcı akışları, wireframe ve App Store\'a hazır arayüz tasarımı. Figma\'da tıklanabilir prototip.', 'icon' => 'M4 5h16v10H4z M8 19h8 M12 15v4'],
    ['title' => 'iOS geliştirme', 'to' => '/ios-uygulama-gelistirme', 'text' => 'Swift ve SwiftUI ile native iPhone ve iPad uygulamaları. Widget, bildirim ve uygulama içi satın alma.', 'icon' => 'M8 3h8a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z M11 18h2'],
    ['title' => 'Android geliştirme', 'to' => '/android-uygulama-gelistirme', 'text' => 'Kotlin ve Jetpack Compose ile modern Android uygulamaları. Farklı ekran boyutlarına tam uyum.', 'icon' => 'M6 9h12v9a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1z M8 9a4 4 0 0 1 8 0 M9 5L8 3 M15 5l1-2'],
    ['title' => 'Backend ve API', 'to' => null, 'text' => 'Node.js ile güvenli API, kullanıcı yönetimi, push bildirim ve yönetim paneli.', 'icon' => 'M4 6h16v4H4z M4 14h16v4H4z M7 8h.01 M7 16h.01'],
    ['title' => 'Yayın ve mağaza', 'to' => null, 'text' => 'App Store ve Google Play gönderimi, mağaza görselleri, ASO ve inceleme süreci yönetimi.', 'icon' => 'M12 3v12 M7 10l5 5 5-5 M5 21h14'],
    ['title' => 'Bakım ve büyüme', 'to' => null, 'text' => 'Yeni iOS ve Android sürümlerine uyum, hata takibi, analitik ve düzenli güncellemeler.', 'icon' => 'M4 17l5-5 4 4 7-7 M14 9h6v6'],
];
?>
<section class="section services">
  <div class="container">
    <?php if ($head): ?>
      <div class="section-head">
        <h2>Mobil uygulama geliştirme hizmetlerimiz</h2>
        <p>Bir uygulamanın ihtiyacı olan her şey tek çatı altında. Fikir aşamasından mağazada yayına ve sonrasına kadar aynı ekip yanınızda.</p>
      </div>
    <?php endif ?>
    <div class="grid">
      <?php foreach ($items as $s): ?>
        <article class="item">
          <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $s['icon'] ?>" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
          <h3><?= e($s['title']) ?></h3>
          <p><?= e($s['text']) ?></p>
          <?php if ($s['to']): ?>
            <a href="<?= e($s['to']) ?>" class="more"><?= e($s['title']) ?> hakkında daha fazla bilgi <span aria-hidden="true">→</span></a>
          <?php endif ?>
        </article>
      <?php endforeach ?>
    </div>
    <?= more_link($more) ?>
  </div>
</section>
