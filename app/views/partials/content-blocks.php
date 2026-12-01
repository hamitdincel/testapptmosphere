<?php /** @var array $sections [['h2' => ..., 'paragraphs' => [...], 'list' => [...]]] */ ?>
<section class="section content">
  <div class="container body">
    <?php foreach ($sections as $sec): ?>
      <article class="block">
        <h2><?= e($sec['h2']) ?></h2>
        <?php foreach ($sec['paragraphs'] ?? [] as $p): ?>
          <p><?= e($p) ?></p>
        <?php endforeach ?>
        <?php if (!empty($sec['list'])): ?>
          <ul class="checks">
            <?php foreach ($sec['list'] as $item): ?><li><?= e($item) ?></li><?php endforeach ?>
          </ul>
        <?php endif ?>
      </article>
    <?php endforeach ?>
  </div>
</section>
