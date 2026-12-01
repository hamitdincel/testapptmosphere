<?php /** @var array $seo  @var string $content */ ?>
<!doctype html>
<html lang="tr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?= render_head($seo) ?>

    <meta name="theme-color" content="<?= e(site('themeColor')) ?>" />
    <meta name="author" content="<?= e(site('name')) ?>" />
    <meta name="format-detection" content="telephone=no" />
    <link rel="icon" href="/favicon.ico" sizes="48x48" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    <link rel="manifest" href="/site.webmanifest" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= asset('/assets/css/style.css') ?>" />
    <script src="<?= asset('/assets/js/app.js') ?>" defer></script>
  </head>
  <body>
    <?php partial('header') ?>
    <main id="main">
<?= $content ?>
    </main>
    <?php partial('footer') ?>
  </body>
</html>
