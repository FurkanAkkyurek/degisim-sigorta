<?php
/*
 | Değişim Sigorta — hosting kurulum / güncelleme betiği
 | GitHub'daki "yayin" sürümünden site.zip'i indirir, HEDEF klasörüne açar,
 | ilk kurulumda .env ve kök .htaccess dosyasını oluşturur, sonra kendini siler.
 | Kullanım: dosyayı sunucuya yükleyin, tarayıcıda  kur.php?anahtar=ANAHTAR  açın.
 | .env, storage/ (teklif kayıtları, ekler) güncellemede korunur.
*/
const ANAHTAR = '__ANAHTAR__';
const HEDEF   = '/home/kara9777/karamandegisimsigorta.com';
const PAKET   = 'https://github.com/FurkanAkkyurek/degisim-sigorta/releases/download/yayin/site.zip';
const SITE    = 'https://karamandegisimsigorta.com';

header('Content-Type: text/plain; charset=utf-8');
if (!hash_equals(ANAHTAR, (string) ($_GET['anahtar'] ?? ''))) { http_response_code(404); exit; }
@set_time_limit(300);
$y = function ($m) { echo $m, "\n"; @ob_flush(); @flush(); };

$y('PHP ' . PHP_VERSION);
if (version_compare(PHP_VERSION, '8.2.0', '<')) { $y('HATA: PHP 8.2 veya üstü gerekli. gcPanel > PHP sürümünden 8.2/8.3 seçin.'); exit; }
foreach (['zip', 'mbstring', 'openssl', 'fileinfo', 'ctype', 'tokenizer', 'xml'] as $e) {
    if (!extension_loaded($e)) { $y("HATA: PHP '$e' eklentisi kapalı."); exit; }
}
if (!is_dir(HEDEF) || !is_writable(HEDEF)) { $y('HATA: hedef klasör yok ya da yazılamıyor: ' . HEDEF); exit; }

// 1) Paketi indir
$zip = HEDEF . '/.site-paket.zip';
$ch = curl_init(PAKET);
$fp = fopen($zip, 'w');
curl_setopt_array($ch, [CURLOPT_FILE => $fp, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 240, CURLOPT_USERAGENT => 'degisim-kur']);
$ok = curl_exec($ch); $kod = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch); fclose($fp);
if (!$ok || $kod !== 200 || filesize($zip) < 100000) { @unlink($zip); $y("HATA: paket indirilemedi (HTTP $kod)."); exit; }
$y('Paket indirildi: ' . round(filesize($zip) / 1048576, 1) . ' MB');

// 2) Geçici klasöre aç
$gecici = HEDEF . '/.kur-gecici';
$sil = function ($d) use (&$sil) {
    if (!is_dir($d)) { @unlink($d); return; }
    foreach (array_diff(scandir($d), ['.', '..']) as $f) { $sil("$d/$f"); }
    @rmdir($d);
};
$sil($gecici);
$z = new ZipArchive();
if ($z->open($zip) !== true || !$z->extractTo($gecici)) { $y('HATA: zip açılamadı.'); exit; }
$z->close(); unlink($zip);
$y('Paket açıldı.');

// 3) Dosyaları yerine taşı (storage içeriği ve .env korunur)
$koru = ['.env', 'storage'];
foreach (array_diff(scandir($gecici), ['.', '..']) as $f) {
    $kaynak = "$gecici/$f"; $hedef = HEDEF . "/$f";
    if ($f === 'storage' && is_dir($hedef)) {
        // yalnızca eksik klasörleri ekle, mevcut kayıtlara dokunma
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($kaynak, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
        foreach ($it as $o) {
            $h = $hedef . substr($o->getPathname(), strlen($kaynak));
            if ($o->isDir() && !is_dir($h)) { mkdir($h, 0775, true); }
            elseif ($o->isFile() && !file_exists($h)) { copy($o->getPathname(), $h); }
        }
        continue;
    }
    if (in_array($f, $koru, true) && file_exists($hedef)) { continue; }
    $sil($hedef);
    rename($kaynak, $hedef);
}
$sil($gecici);
$y('Dosyalar yerleştirildi.');

// 4) Hosting'in varsayılan karşılama sayfasını kaldır
foreach (['index.html', 'index.htm', 'default.html'] as $f) {
    if (is_file(HEDEF . "/$f")) { rename(HEDEF . "/$f", HEDEF . "/$f.eski"); $y("$f -> $f.eski"); }
}

// 5) .env (yalnızca ilk kurulumda)
if (!file_exists(HEDEF . '/.env')) {
    $env = file_get_contents(HEDEF . '/.env.example');
    $ayar = [
        'APP_ENV' => 'production', 'APP_DEBUG' => 'false', 'APP_URL' => SITE,
        'APP_KEY' => 'base64:' . base64_encode(random_bytes(32)), 'LOG_LEVEL' => 'error',
    ];
    foreach ($ayar as $k => $v) { $env = preg_replace('/^' . $k . '=.*$/m', "$k=$v", $env); }
    file_put_contents(HEDEF . '/.env', $env);
    @chmod(HEDEF . '/.env', 0640);
    $y('.env oluşturuldu (production, yeni APP_KEY).');
} else {
    $y('.env korundu.');
}

// 6) Kök .htaccess: her isteği public/ klasörüne yönlendir, HTTPS'e zorla
$ht = <<<HT
# Değişim Sigorta — kök yönlendirme (kur.php oluşturdu)
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} !=on
    RewriteCond %{HTTP:X-Forwarded-Proto} !https
    RewriteCond %{HTTP_HOST} !^localhost
    RewriteCond %{REQUEST_URI} !^/\.well-known/
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    RewriteCond %{REQUEST_URI} !^/\.well-known/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
<FilesMatch "^\.">
    Require all denied
</FilesMatch>
<FilesMatch "^\.well-known">
    Require all granted
</FilesMatch>
HT;
$eski = is_file(HEDEF . '/.htaccess') ? file_get_contents(HEDEF . '/.htaccess') : '';
if (strpos($eski, '(kur.php oluşturdu)') === false) {
    if ($eski !== '') {
        copy(HEDEF . '/.htaccess', HEDEF . '/.htaccess.hosting-yedek');
        $y("Hosting'in mevcut .htaccess içeriği (korunuyor, yedek: .htaccess.hosting-yedek):\n" . $eski);
        $ht .= "\n\n# --- hosting'in önceki ayarları (PHP sürümü vb.) ---\n" . $eski;
    }
    file_put_contents(HEDEF . '/.htaccess', $ht);
    $y('Kök .htaccess yazıldı.');
} else {
    $y('Kök .htaccess zaten hazır.');
}

// 7) İzinler ve önbellek temizliği
foreach (['storage', 'storage/app', 'storage/app/private', 'storage/framework', 'storage/framework/cache', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $d) {
    $p = HEDEF . "/$d"; if (!is_dir($p)) { mkdir($p, 0775, true); } @chmod($p, 0775);
}
foreach (glob(HEDEF . '/bootstrap/cache/*.php') as $f) { if (basename($f) !== 'packages.php' && basename($f) !== 'services.php') { @unlink($f); } }
foreach (glob(HEDEF . '/storage/framework/views/*.php') as $f) { @unlink($f); }
$y('İzinler ayarlandı, önbellek temizlendi.');

$y("\nKURULUM TAMAM. Site: " . SITE);
@unlink(__FILE__);
$y('kur.php silindi.');
