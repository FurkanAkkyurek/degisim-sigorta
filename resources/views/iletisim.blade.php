@extends('layouts.app')
@section('baslik', 'İletişim ve Teklif | Değişim Sigorta Karaman')
@section('aciklama', 'Değişim Sigorta Karaman iletişim: 444 88 49 · WhatsApp · '.config('firma.adres').', Karaman. Ücretsiz sigorta teklifi alın.')

@section('icerik')
<section class="sayfa-bas iletisim-bas">
    <svg class="ipek" data-ipek viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap sayfa-bas-ic">
        <nav class="iz" aria-label="Sayfa yolu" data-giris="1"><a href="{{ route('anasayfa') }}">Ana sayfa</a><span>/</span><b>İletişim</b></nav>
        <h1 class="dev dev-orta" data-kelime>Bir telefon, bir mesaj. Gerisi bizde.</h1>
        <p class="giris-alt" data-giris="3">Teklif almak, poliçenizi yenilemek ya da hasar bildirmek için size en kolay yoldan ulaşın. Ücretsiz, bağlayıcı değil.</p>
        <span class="acik-rozet" data-acik-durum data-saatler='@json(config("firma.saat_kural"))' data-giris="4"><i></i><b>—</b></span>
    </div>
</section>

<section class="iletisim-aksiyon">
    <div class="kap ia-ic">
        <a href="tel:{{ config('firma.telefon_link') }}" class="ia ia-tel" data-belir>
            <span class="ia-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span>
            <small>Hemen arayın</small><b>{{ config('firma.telefon') }}</b><span class="ia-alt">Tek numara, tüm sigortalar →</span>
        </a>
        @if (config('firma.whatsapp'))
            <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="ia ia-wa" data-belir>
                <span class="ia-ikon">@include('partials.wa-ikon')</span>
                <small>WhatsApp · 7/24</small><b>Mesaj yazın</b><span class="ia-alt">Ruhsat veya poliçe fotoğrafını gönderin →</span>
            </a>
        @endif
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('firma.lat') }},{{ config('firma.lng') }}" target="_blank" rel="noopener" class="ia" data-belir>
            <span class="ia-ikon">@include('partials.ikon', ['ad' => 'house'])</span>
            <small>Ofisimize gelin</small><b>Yol tarifi</b><span class="ia-alt">{{ config('firma.adres') }} →</span>
        </a>
        <a href="https://www.instagram.com/{{ config('firma.instagram') }}/" target="_blank" rel="noopener" class="ia" data-belir>
            <span class="ia-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></span>
            <small>Instagram</small><b>{{ '@'.config('firma.instagram') }}</b><span class="ia-alt">Kampanya ve duyurular →</span>
        </a>
    </div>
</section>

@include('partials.teklif-bolum')
@include('partials.ofis')
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
@endpush
