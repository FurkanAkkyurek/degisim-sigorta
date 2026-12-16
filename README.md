# Değişim Sigorta — web sitesi (Laravel 11)

Fuli Creative için hazırlanmıştır. Veritabanı gerektirmez.

## Kurulum

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan gorseller:indir      # Unsplash fotoğraflarını public/img klasörüne indirir
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Hosting'de belge kökü `public/` klasörü olmalı. `storage/` ve `bootstrap/cache/` yazılabilir olmalı.

## Düzenleme

| Ne | Nerede |
|---|---|
| Telefon, adres, saatler, Instagram, konum | `config/firma.php` |
| WhatsApp, e-posta, teklif e-postası | `.env` → `FIRMA_WHATSAPP`, `FIRMA_EPOSTA`, `TEKLIF_EPOSTA` |
| Branş metinleri, kapsam, gerekenler | `config/branslar.php` |
| Fotoğraflar | `config/gorseller.php` (Unsplash) veya `public/img/{anahtar}.jpg` dosyasını değiştirin |
| Tasarım / animasyonlar | `public/css/site.css`, `public/js/site.js` |
| Sayfalar | `resources/views/` |

Teklif formları `storage/app/teklifler.jsonl` dosyasına kaydedilir; `TEKLIF_EPOSTA` ve `MAIL_*` ayarları yapılmışsa ayrıca e-posta gelir.

## Animasyonlar (özgün kod)
- Açılışta lacivert yükleyici, logo dönerek gelir
- Giriş panosu 3B olarak eğilip yerine oturur; fareyle hafifçe döner
- Branş kartlarında simgeler noktalardan oluşur, dalga halinde nabız atar, fare yaklaşınca büyür
- Lacivert bölümlerde ince ipek çizgiler kendini çizer ve yavaşça dalgalanır
- Telefon numarası ve adım numaraları odometre gibi yuvarlanarak gelir
- Başlıklar kelime kelime maskeden yükselir; fotoğraflarda paralaks, fotoğraf şeridi kaydırmayla kayar
