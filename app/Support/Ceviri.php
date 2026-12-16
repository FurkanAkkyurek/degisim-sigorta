<?php

namespace App\Support;

/**
 * Türkçe sayfayı İngilizceye çevirir.
 * Şablonlar tek kalır; metinler lang/en.json sözlüğünden bire bir eşleşmeyle değişir.
 * Eşleşmeyen metin olduğu gibi kalır (sayfa bozulmaz, yalnızca o cümle Türkçe görünür).
 */
class Ceviri
{
    private static ?array $sozluk = null;

    public static function sozluk(string $dosya): array
    {
        return self::$sozluk ??= (json_decode((string) @file_get_contents($dosya), true) ?: []);
    }

    /** @param callable(string):string $baglanti  site içi bağlantıyı İngilizce karşılığına çevirir */
    public static function sayfa(string $html, array $s, callable $baglanti): string
    {
        $cevir = function (string $t) use ($s) {
            $sade = trim(preg_replace('/\s+/u', ' ', html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($sade === '' || ! isset($s[$sade])) return $t;
            preg_match('/^\s*/u', $t, $bas); preg_match('/\s*$/u', $t, $son);
            return $bas[0] . htmlspecialchars($s[$sade], ENT_QUOTES | ENT_HTML5, 'UTF-8', false) . $son[0];
        };
        // script ve style bloklarına dokunma
        $parcalar = preg_split('#(<script\b.*?</script>|<style\b.*?</style>)#si', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($parcalar as $i => &$p) {
            if ($i % 2) continue;
            $p = preg_replace_callback('/>([^<>]+)</u', fn ($m) => '>' . $cevir($m[1]) . '<', $p);
            $p = preg_replace_callback('/\b(alt|aria-label|placeholder|title|content|data-balon|data-yazi)="([^"]*)"/u',
                fn ($m) => $m[1] . '="' . $cevir($m[2]) . '"', $p);
            $p = preg_replace_callback('/\bhref="([^"#][^"]*)"/u', fn ($m) => 'href="' . $baglanti($m[1]) . '"', $p);
        }
        $html = implode('', $parcalar);
        return preg_replace('/<html lang="tr"/', '<html lang="en"', $html, 1);
    }
}
