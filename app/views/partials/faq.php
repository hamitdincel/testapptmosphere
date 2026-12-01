<?php
/** @var array $faqs  @var string $title  @var bool $head  @var ?array $more */
$title ??= 'Sık sorulan sorular';
$head ??= true;
$more ??= null;
?>
<section class="section faq">
  <div class="container">
    <?php if ($head): ?>
      <div class="section-head">
        <h2><?= e($title) ?></h2>
      </div>
    <?php endif ?>
    <div class="list">
      <?php foreach ($faqs as $i => $f): ?>
        <details<?= $i === 0 ? ' open' : '' ?>>
          <summary><h3><?= e($f['q']) ?></h3></summary>
          <p><?= e($f['a']) ?></p>
        </details>
      <?php endforeach ?>
    </div>
    <?= more_link($more) ?>
  </div>
</section>
