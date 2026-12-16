@extends('layouts.app')
@section('baslik', 'Oyna, İndirimi Kap | Değişim Sigorta Kampanya')
@section('aciklama', config('oyun.aciklama'))
@section('govde', 'sayfa-oyun')

@section('icerik')
<section class="oyun-bolum">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap oyun-ic">
        <div class="oyun-metin">
            <nav class="iz" aria-label="Sayfa yolu"><a href="{{ route('anasayfa') }}">Ana sayfa</a><span>/</span><b>Kampanya</b></nav>
            <h1 class="dev dev-orta" data-kelime>{{ config('oyun.baslik') }}</h1>
            <p class="giris-alt">{{ config('oyun.aciklama') }}</p>
            <ul class="oyun-kurallar">
                <li><kbd>←</kbd><kbd>→</kbd> ya da ekrandaki düğmelerle şerit değiştir.</li>
                <li>Karşıdan gelen araçlara, dubalara ve çukurlara çarpma.</li>
                <li>{{ config('oyun.sure') }} saniye dayan, bitiş çizgisine ulaş, kodunu kap.</li>
            </ul>
            <p class="kucuk-not kucuk-not-acik">{{ config('oyun.kosul') }}</p>
        </div>

        <div class="oyun" data-oyun data-sure="{{ config('oyun.sure') }}" data-onek="{{ config('oyun.kod_onek') }}">
            <div class="oyun-ust">
                <span>Mesafe</span>
                <div class="oyun-ilerleme"><i data-oyun-ilerleme></i><b>🏁</b></div>
                <span data-oyun-sayac>0%</span>
            </div>
            <canvas data-oyun-tuval width="420" height="640" aria-label="Trafik oyunu"></canvas>
            <div class="oyun-perde" data-oyun-perde>
                <div data-ekran="basla">
                    <b>Hazır mısın?</b>
                    <p>Şeridini değiştir, engellerden kaç, bitişe ulaş.</p>
                    <button type="button" class="dugme dugme-altin" data-oyun-basla>Başla</button>
                </div>
                <div data-ekran="kaybet" hidden>
                    <b>Çarptın!</b>
                    <p>Merak etme, gerçek hayatta kasko var. <span data-oyun-sonuc></span></p>
                    <button type="button" class="dugme dugme-altin" data-oyun-basla>Tekrar dene</button>
                </div>
                <div data-ekran="kazan" hidden>
                    <b>Tebrikler, bitişe ulaştın!</b>
                    <p>{{ config('oyun.odul') }}. Kodun:</p>
                    <span class="oyun-kod" data-oyun-kod></span>
                    <a href="{{ route('iletisim') }}?brans=kasko#teklif" class="dugme dugme-altin" data-oyun-teklif>Kodla teklif al <span class="ok">→</span></a>
                </div>
            </div>
            <div class="oyun-dugmeler">
                <button type="button" data-oyun-sol aria-label="Sola"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-oyun-sag aria-label="Sağa"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
    </div>
</section>
@endsection
