# Apptmosphere (PHP)

Mobil uygulama stüdyosu web sitesi, saf PHP 8.1+ ile. Framework, Composer ya da derleme adımı yoktur.
Vue/Node sürümüyle aynı sayfaları, tasarımı, içeriği ve SEO etiketlerini üretir.

## Geliştirme

```bash
php -S localhost:8000 -t public public/index.php
```

Site: http://localhost:8000

## Canlıya alma

**Apache (önerilen):** Belge kökünü (DocumentRoot) `public/` klasörü yapın. `public/.htaccess` yönlendirme, sıkıştırma ve önbellek ayarlarını içerir. `mod_rewrite` açık olmalı.

**Paylaşımlı hosting (belge kökü değiştirilemiyorsa):** Projenin tamamını `public_html` içine yükleyin. Kök dizindeki `.htaccess` istekleri `public/` klasörüne yönlendirir; `app/` ve `storage/` dışarıdan erişilemez.

**Nginx:**

```nginx
server {
    server_name apptmosphere.com;
    root /var/www/apptmosphere/public;
    index index.php;

    location / { try_files $uri /index.php$is_args$args; }
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
    location ~* \.(css|js)$ { expires 1y; add_header Cache-Control "public, immutable"; }
    gzip on;
    gzip_types text/css application/javascript application/json application/xml image/svg+xml;
}
```

`storage/` klasörü web sunucusu kullanıcısı tarafından yazılabilir olmalı (`chmod 775 storage`).

Alan adı `https://apptmosphere.com` değilse `app/data/site.php` içindeki `url` değerini değiştirin ya da sunucuda `SITE_URL` ortam değişkenini tanımlayın. Canonical, sitemap ve yapısal veri bu adresi kullanır.

## Sayfalar

| Adres | Şablon |
|---|---|
| `/` | `app/views/pages/home.php` |
| `/hizmetler`, `/projeler`, `/surec`, `/sss`, `/iletisim` | `app/views/pages/page-*.php` |
| `/ios-uygulama-gelistirme`, `/android-uygulama-gelistirme`, `/mobil-uygulama-tasarimi` | `app/views/pages/service.php` |
| Bilinmeyen adresler | `app/views/pages/404.php` (gerçek 404 durum kodu) |

Yeni hizmet sayfası için `app/data/services.php` dosyasına kayıt eklemek yeterli; rota, menü/footer linkleri, sitemap ve yapısal veri otomatik oluşur.

## SEO

- Tüm sayfalar sunucuda tam HTML olarak üretilir.
- Başlık, açıklama, canonical, Open Graph ve JSON-LD (ProfessionalService, WebSite, Service, BreadcrumbList, FAQPage): `app/seo.php`.
- `/sitemap.xml` ve `/robots.txt` dinamik üretilir.
- Sondaki `/`, `.html` ve `/index.php` 301 ile temiz adrese yönlenir.

## İletişim formu

- `/iletisim` sayfasındaki form JavaScript olmadan çalışır (Post/Redirect/Get).
- CSRF koruması, IP başına dakikada 5 istek sınırı ve bot tuzağı (gizli `website` alanı) vardır.
- Mesajlar `storage/messages.json` dosyasına kaydedilir (git'e eklenmez).

## API

| Yöntem | Yol | Açıklama |
|---|---|---|
| GET | `/api/health` | Sağlık kontrolü |
| GET | `/api/projects` | Proje listesi (`app/data/projects.php`) |
| POST | `/api/contact` | JSON ile iletişim formu. Alanlar: `name`, `email`, `budget`, `message` |

## Yapı

```
public/index.php          Tüm isteklerin girdiği ön denetleyici (rotalar burada)
public/assets/            CSS ve JavaScript
public/.htaccess          Apache ayarları
app/bootstrap.php         Başlangıç
app/helpers.php           Yardımcı fonksiyonlar (e(), partial(), render() ...)
app/seo.php               Meta etiketler, yapısal veri, sitemap, robots
app/contact.php           Form doğrulama, istek sınırı, kayıt, CSRF
app/data/                 Site bilgileri, hizmetler, sayfa metinleri, SSS, projeler
app/views/layout.php      Ortak HTML iskeleti
app/views/partials/       Header, footer ve sayfa bölümleri
app/views/pages/          Sayfa şablonları
storage/                  Form mesajları ve istek sınırı kayıtları
```

## Yapılacaklar

- `app/data/projects.php` içindeki örnek projeleri gerçek işlerle değiştirin.
- Form mesajlarının e-posta ile gelmesi için `contact_save()` sonrasına PHPMailer veya bir e-posta servisi ekleyin.
