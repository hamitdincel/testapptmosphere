<footer class="footer dark">
  <div class="container top">
    <div class="brand">
      <?= logo(44, '#1a1d23') ?>
      <div>
        <strong>Apptmosphere</strong>
        <p>İstanbul merkezli, iOS ve Android için mobil uygulama geliştirme stüdyosu.</p>
      </div>
    </div>
    <div class="cols">
      <div>
        <p class="h">Hizmetler</p>
        <a href="/hizmetler">Tüm hizmetler</a>
        <?php foreach (data('services') as $s): ?>
          <a href="/<?= e($s['slug']) ?>"><?= e($s['name']) ?></a>
        <?php endforeach ?>
      </div>
      <div>
        <p class="h">Sayfalar</p>
        <a href="/">Ana sayfa</a>
        <a href="/projeler">Projeler</a>
        <a href="/surec">Süreç</a>
        <a href="/sss">Sık sorulan sorular</a>
        <a href="/iletisim">İletişim</a>
      </div>
      <div>
        <p class="h">İletişim</p>
        <a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a>
        <span><?= e(site('city')) ?>, Türkiye</span>
      </div>
    </div>
  </div>
  <div class="container bottom">
    <span>© <?= date('Y') ?> Apptmosphere. Tüm hakları saklıdır.</span>
  </div>
</footer>
