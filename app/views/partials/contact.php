<?php
/** @var array $form ['token', 'sent', 'errors', 'error', 'old'] */
$errors = $form['errors'];
$old = $form['old'];
$val = fn (string $k, string $default = '') => e($old[$k] ?? $default);
$invalid = fn (string $k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="' . $k . '-err"' : '';
$err = fn (string $k) => isset($errors[$k]) ? '<small id="' . $k . '-err" class="err">' . e($errors[$k]) . '</small>' : '';
?>
<section class="section contact" id="form">
  <div class="container grid">
    <div class="intro">
      <ul class="points">
        <li>Gizlilik sözleşmesi imzalamaya hazırız</li>
        <li>Kaynak kod ve tüm haklar size ait</li>
        <li>Sabit fiyat ya da sprint bazlı çalışma</li>
      </ul>
      <address class="direct">
        <span>Doğrudan yazın</span>
        <a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a>
        <span><?= e(site('city')) ?>, Türkiye</span>
      </address>
    </div>

    <div class="panel">
      <?php if ($form['sent']): ?>
        <div class="done" role="status">
          <h2>Teşekkürler, mesajınız alındı.</h2>
          <p>En kısa sürede e-posta ile size dönüş yapacağız.</p>
          <a href="/iletisim" class="btn btn-primary">Yeni mesaj yaz</a>
        </div>
      <?php else: ?>
        <form method="post" action="/iletisim" novalidate>
          <input type="hidden" name="_token" value="<?= e($form['token']) ?>" />
          <div class="field">
            <label for="name">Adınız</label>
            <input id="name" name="name" autocomplete="name" required minlength="2" value="<?= $val('name') ?>"<?= $invalid('name') ?> />
            <?= $err('name') ?>
          </div>
          <div class="field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="<?= $val('email') ?>"<?= $invalid('email') ?> />
            <?= $err('email') ?>
          </div>
          <div class="field">
            <label for="budget">Tahmini bütçe</label>
            <select id="budget" name="budget"<?= $invalid('budget') ?>>
              <?php foreach (CONTACT_BUDGETS as $value => $label): ?>
                <option value="<?= e($value) ?>"<?= ($old['budget'] ?? 'belirsiz') === $value ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach ?>
            </select>
            <?= $err('budget') ?>
          </div>
          <div class="field">
            <label for="message">Projeniz</label>
            <textarea id="message" name="message" rows="5" required minlength="10" placeholder="Uygulama ne yapacak, kimler kullanacak, bir son tarih var mı?"<?= $invalid('message') ?>><?= $val('message') ?></textarea>
            <?= $err('message') ?>
          </div>
          <div class="hp" aria-hidden="true">
            <label for="website">Web sitesi</label>
            <input id="website" name="website" tabindex="-1" autocomplete="off" />
          </div>
          <?php if ($form['error']): ?><p class="err" role="alert"><?= e($form['error']) ?></p><?php endif ?>
          <button type="submit" class="btn btn-primary submit">Gönder</button>
        </form>
      <?php endif ?>
    </div>
  </div>
</section>
