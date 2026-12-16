<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class TeklifController extends Controller
{
    public function gonder(Request $request)
    {
        // Bot tuzağı: gizli alan doluysa sessizce geç.
        if ($request->filled('web_adresi')) {
            return back()->with('teklif_ok', true);
        }

        $veri = $request->validate([
            'ad'      => ['required', 'string', 'max:80'],
            'telefon' => ['required', 'string', 'max:20', 'regex:/^[0-9 +()\-]{10,20}$/'],
            'brans'   => ['required', 'string', 'in:'.implode(',', array_keys(config('branslar')))],
            'not'     => ['nullable', 'string', 'max:600'],
            'kod'     => ['nullable', 'string', 'max:24', 'regex:/^[A-Z0-9-]*$/'],
            'kvkk'    => ['accepted'],
        ], [
            'ad.required'      => 'Adınızı yazın.',
            'telefon.required' => 'Size ulaşabileceğimiz bir telefon numarası yazın.',
            'telefon.regex'    => 'Telefon numarasını kontrol edin.',
            'brans.in'         => 'Bir sigorta türü seçin.',
            'kvkk.accepted'    => 'Devam etmek için aydınlatma metnini onaylayın.',
        ]);

        $kayit = [
            'tarih'   => now()->toDateTimeString(),
            'ad'      => $veri['ad'],
            'telefon' => $veri['telefon'],
            'brans'   => config("branslar.{$veri['brans']}.ad"),
            'not'     => $veri['not'] ?? '',
            'kod'     => $veri['kod'] ?? '',
            'ip'      => $request->ip(),
        ];

        Storage::append('teklifler.jsonl', json_encode($kayit, JSON_UNESCAPED_UNICODE));

        if ($alici = config('firma.teklif_eposta')) {
            try {
                Mail::raw(
                    "Yeni teklif talebi\n\nAd: {$kayit['ad']}\nTelefon: {$kayit['telefon']}\nSigorta: {$kayit['brans']}\nNot: {$kayit['not']}\nKampanya kodu: {$kayit['kod']}\nTarih: {$kayit['tarih']}",
                    fn ($m) => $m->to($alici)->subject("Teklif talebi — {$kayit['brans']} — {$kayit['ad']}")
                );
            } catch (\Throwable $e) {
                Log::warning('Teklif e-postası gönderilemedi: '.$e->getMessage());
            }
        }

        return back()->with('teklif_ok', true)->withFragment('teklif');
    }
}
