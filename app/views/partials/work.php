<?php
/** @var bool $head  @var ?array $more  @var int $limit  @var bool $filterable */
$head ??= true;
$more ??= null;
$limit ??= 0;
$filterable ??= true;
$projects = data('projects');
if ($limit) $projects = array_slice($projects, 0, $limit);
?>
<section class="section work">
  <div class="container">
    <?php if ($head || $filterable): ?>
      <div class="head">
        <?php if ($head): ?>
          <div class="section-head">
            <h2>Geliştirdiğimiz mobil uygulamalar</h2>
            <p>Seyahatten finansa, farklı sektörlerden iOS ve Android uygulamaları.</p>
          </div>
        <?php endif ?>
        <?php if ($filterable): ?>
          <div class="filters" role="group" aria-label="Platform filtresi" data-filter-for="projects">
            <?php foreach (['Tümü', 'iOS', 'Android'] as $f): ?>
              <button type="button" data-filter="<?= e($f) ?>" aria-pressed="<?= $f === 'Tümü' ? 'true' : 'false' ?>"><?= e($f) ?></button>
            <?php endforeach ?>
          </div>
        <?php endif ?>
      </div>
    <?php endif ?>

    <?php if ($filterable): ?><p class="state" data-empty hidden>Bu platformda proje yok.</p><?php endif ?>

    <div class="grid" id="projects">
      <?php foreach ($projects as $p): ?>
        <article class="project" data-platforms="<?= e(implode(' ', $p['platforms'])) ?>">
          <div class="cover" style="background: <?= e($p['color']) ?>" aria-hidden="true">
            <div class="mini">
              <span class="dot"></span>
              <strong><?= e($p['name']) ?></strong>
              <i></i><i class="short"></i><i></i>
            </div>
          </div>
          <div class="meta">
            <div class="title">
              <h3><?= e($p['name']) ?></h3>
              <span><?= e($p['category']) ?></span>
            </div>
            <p><?= e($p['summary']) ?></p>
            <ul>
              <?php foreach ($p['platforms'] as $pl): ?><li><?= e($pl) ?></li><?php endforeach ?>
            </ul>
          </div>
        </article>
      <?php endforeach ?>
    </div>
    <?= more_link($more) ?>
  </div>
</section>
