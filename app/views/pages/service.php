<?php
/** @var array $s  — hizmet kaydı (app/data/services.php) */
ob_start(); ?>
<div class="cta">
  <a href="/iletisim" class="btn btn-primary">Ücretsiz teklif alın</a>
  <a href="/projeler" class="btn btn-ghost">Projelere göz atın</a>
</div>
<dl class="facts">
  <?php foreach ($s['highlights'] as $h): ?>
    <div>
      <dt><?= e($h['value']) ?></dt>
      <dd><?= e($h['label']) ?></dd>
    </div>
  <?php endforeach ?>
</dl>
<?php
$extra = ob_get_clean();

partial('page-hero', [
    'crumbs' => [['Ana sayfa', '/'], ['Hizmetler', '/hizmetler'], [$s['name']]],
    'title' => $s['h1'],
    'lead' => $s['lead'],
    'extra' => $extra,
]);
partial('content-blocks', ['sections' => $s['sections']]);
partial('process', ['more' => ['to' => '/surec', 'label' => 'Sürecin ayrıntıları']]);
partial('faq', ['faqs' => $s['faqs'], 'title' => $s['name'] . ' hakkında sık sorulan sorular']);

$others = array_filter(data('services'), fn ($o) => $o['slug'] !== $s['slug']);
?>
<section class="section others">
  <div class="container">
    <div class="section-head">
      <h2>Diğer hizmetlerimiz</h2>
    </div>
    <div class="grid">
      <?php foreach ($others as $o): ?>
        <a href="/<?= e($o['slug']) ?>" class="card">
          <strong><?= e($o['name']) ?></strong>
          <span><?= e($o['lead']) ?></span>
        </a>
      <?php endforeach ?>
    </div>
    <?= more_link(['to' => '/hizmetler', 'label' => 'Tüm hizmetler']) ?>
  </div>
</section>
<?php partial('cta-band');
