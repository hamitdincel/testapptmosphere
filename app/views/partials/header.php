<header class="header">
  <div class="container bar">
    <a href="/" class="brand" aria-label="Apptmosphere ana sayfa">
      <?= logo(34, '#0f1115') ?>
      <span>Apptmosphere</span>
    </a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav">
      <span class="sr">Menü</span>
      <svg class="i-open" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
      <svg class="i-close" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
    </button>
    <nav id="nav" class="nav" aria-label="Ana menü">
      <?= nav_link('/hizmetler', 'Hizmetler') ?>
      <?= nav_link('/projeler', 'Projeler') ?>
      <?= nav_link('/surec', 'Süreç') ?>
      <?= nav_link('/sss', 'SSS') ?>
      <?= nav_link('/iletisim', 'İletişim') ?>
      <a href="/iletisim" class="btn btn-primary">Proje başlat</a>
    </nav>
  </div>
</header>
