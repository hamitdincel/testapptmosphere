<?php
/**
 * Alt sayfaların koyu başlık alanı: breadcrumb + H1 + açıklama
 * @var array $crumbs [[label, path], ..., [label]]  — son öğe mevcut sayfa
 * @var string $title
 * @var string $lead
 * @var string $extra  (isteğe bağlı ek HTML)
 */
$last = count($crumbs) - 1;
?>
<section class="page-hero dark">
  <div class="container">
    <nav class="crumbs" aria-label="Sayfa konumu">
      <ol>
        <?php foreach ($crumbs as $i => $c): ?>
          <?php if ($i < $last): ?>
            <li><a href="<?= e($c[1]) ?>"><?= e($c[0]) ?></a></li>
          <?php else: ?>
            <li aria-current="page"><?= e($c[0]) ?></li>
          <?php endif ?>
        <?php endforeach ?>
      </ol>
    </nav>
    <h1><?= e($title) ?></h1>
    <?php if (!empty($lead)): ?><p class="lead"><?= e($lead) ?></p><?php endif ?>
    <?= $extra ?? '' ?>
  </div>
</section>
