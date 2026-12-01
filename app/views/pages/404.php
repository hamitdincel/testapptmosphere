<section class="section">
  <div class="container nf">
    <p class="code">404</p>
    <h1>Aradığınız sayfa bulunamadı.</h1>
    <p class="muted">Sayfa taşınmış ya da kaldırılmış olabilir. Aşağıdaki bağlantılardan devam edebilirsiniz.</p>
    <ul>
      <li><a href="/">Ana sayfa</a></li>
      <li><a href="/hizmetler">Hizmetler</a></li>
      <li><a href="/projeler">Projeler</a></li>
      <li><a href="/iletisim">İletişim</a></li>
      <?php foreach (data('services') as $s): ?>
        <li><a href="/<?= e($s['slug']) ?>"><?= e($s['name']) ?></a></li>
      <?php endforeach ?>
    </ul>
  </div>
</section>
