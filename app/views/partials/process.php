<?php
/** @var bool $head  @var ?array $more */
$head ??= true;
$more ??= null;
$steps = [
    ['1', 'Keşif', '1 hafta', 'Hedef kullanıcıyı, iş modelini ve ilk sürümün kapsamını birlikte netleştiriyoruz.'],
    ['2', 'Tasarım', '2–3 hafta', 'Akışlar, arayüz ve tıklanabilir prototip. Kodlamaya başlamadan önce onayınızı alıyoruz.'],
    ['3', 'Geliştirme', '6–12 hafta', 'İki haftalık sprintler. Her sprint sonunda telefonunuza test sürümü gönderiyoruz.'],
    ['4', 'Yayın ve destek', 'Sürekli', 'Mağaza gönderimi, ilk kullanıcı geri bildirimleri ve düzenli güncellemeler.'],
];
?>
<section class="section dark process">
  <div class="container">
    <?php if ($head): ?>
      <div class="section-head">
        <h2>Mobil uygulama geliştirme sürecimiz</h2>
        <p>Dört adım, net süreler. Ortalama bir uygulama 10–16 haftada mağazada.</p>
      </div>
    <?php endif ?>
    <ol class="steps">
      <?php foreach ($steps as [$n, $title, $time, $text]): ?>
        <li>
          <span class="n"><?= $n ?></span>
          <h3><?= e($title) ?></h3>
          <span class="time"><?= e($time) ?></span>
          <p><?= e($text) ?></p>
        </li>
      <?php endforeach ?>
    </ol>
    <?= more_link($more) ?>
  </div>
</section>
