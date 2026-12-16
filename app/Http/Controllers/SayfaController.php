<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SayfaController extends Controller
{
    public function anasayfa()
    {
        return view('anasayfa', ['branslar' => config('branslar')]);
    }

    public function sigortalar()
    {
        return view('sigortalar', ['branslar' => config('branslar')]);
    }

    public function brans(string $slug)
    {
        $branslar = config('branslar');
        abort_unless(isset($branslar[$slug]), 404);

        $digerleri = collect($branslar)->except($slug)->take(3)->all();

        return view('brans', [
            'slug' => $slug,
            'b' => $branslar[$slug],
            'digerleri' => $digerleri,
            'branslar' => $branslar,
        ]);
    }

    public function hakkimizda()
    {
        return view('hakkimizda', ['branslar' => config('branslar')]);
    }

    public function iletisim()
    {
        return view('iletisim', ['branslar' => config('branslar')]);
    }

    public function sitemap(): Response
    {
        $adresler = [route('anasayfa'), route('sigortalar'), route('hasar'), route('sss'), route('kampanya'), route('hakkimizda'), route('iletisim')];
        foreach (array_keys(config('branslar')) as $slug) {
            $adresler[] = route('brans', $slug);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($adresler as $a) {
            $xml .= '<url><loc>'.e($a).'</loc></url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
