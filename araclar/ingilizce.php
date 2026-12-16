<?php
// Statik İngilizce sürüm: kaynak klasördeki Türkçe sayfaları <kaynak>/en/ altına çevirir.
// Kullanım: php ingilizce.php <proje> <kaynak-klasor>
[$_, $proje, $kaynak] = $argv;
require $proje . '/app/Support/Ceviri.php';
$s = App\Support\Ceviri::sozluk($proje . '/lang/en.json');
@mkdir("$kaynak/en");
$link = function (string $h) {
    if (preg_match('#^(https?:|tel:|mailto:|//)#', $h)) return $h;
    if (preg_match('#^(css|js|img)/#', $h)) return '../' . $h;
    return $h;   // sayfa bağlantıları en/ içinde aynı adla durur
};
foreach (glob("$kaynak/*.html") as $f) {
    $h = App\Support\Ceviri::sayfa(file_get_contents($f), $s, $link);
    // görseller, betikler, stiller
    $h = preg_replace('#((?:src|srcset|data-[a-z-]+)=["\'])(css|js|img)/#', '$1../$2/', $h);
    $h = preg_replace('#(url\(["\']?)(img)/#', '$1../$2/', $h);
    $h = preg_replace('#(<link[^>]+href=")(css|img)/#', '$1../$2/', $h);
    file_put_contents("$kaynak/en/" . basename($f), $h);
}
echo count(glob("$kaynak/en/*.html")) . " EN sayfa\n";
