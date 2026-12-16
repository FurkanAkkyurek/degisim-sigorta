<?php

namespace App\Http\Middleware;

use App\Support\Ceviri;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/** /en altındaki sayfaları İngilizce sunar. */
class Ingilizce
{
    public function handle(Request $request, Closure $next)
    {
        App::setLocale('en');
        $yanit = $next($request);
        if (! str_contains((string) $yanit->headers->get('Content-Type'), 'text/html')) return $yanit;

        $kok = rtrim(url('/'), '/');
        $baglanti = function (string $h) use ($kok) {
            if (! str_starts_with($h, $kok)) return $h;
            $yol = substr($h, strlen($kok));
            if (preg_match('#^/(en|css|js|img|storage|sitemap\.xml|teklif)(/|$|\?)#', $yol)) return $h;
            return $kok . '/en' . ($yol === '/' ? '' : $yol);
        };
        $yanit->setContent(Ceviri::sayfa($yanit->getContent(), Ceviri::sozluk(lang_path('en.json')), $baglanti));
        return $yanit;
    }
}
