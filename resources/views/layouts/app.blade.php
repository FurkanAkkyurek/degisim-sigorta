<!DOCTYPE html>
<html lang="tr" data-kok="{{ rtrim(parse_url(url('/'), PHP_URL_PATH) ?? '', '/') }}/">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('baslik', config('firma.ad').' | '.config('firma.slogan'))</title>
    <meta name="description" content="@yield('aciklama', 'Karaman Değişim Sigorta: trafik, kasko, DASK, konut, sağlık, işyeri, inşaat ve nakliyat sigortasında birden çok şirketten karşılaştırmalı teklif. 444 88 49')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <link rel="alternate" hreflang="tr" href="{{ url('/') }}">
    <link rel="alternate" hreflang="en" href="{{ url('/en') }}">
    <meta property="og:site_name" content="{{ config('firma.ad') }}">
    <meta property="og:title" content="@yield('baslik', config('firma.ad'))">
    <meta property="og:image" content="{{ gorsel('yol', 1200) }}">
    <meta name="theme-color" content="#071a45">
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=1.3.0">

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'InsuranceAgency',
        'name' => config('firma.unvan'),
        'alternateName' => config('firma.ad'),
        'telephone' => config('firma.telefon'),
        'url' => url('/'),
        'image' => gorsel('yol', 1200),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('firma.adres'),
            'addressLocality' => 'Karaman',
            'postalCode' => '70100',
            'addressCountry' => 'TR',
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('firma.lat'), 'longitude' => config('firma.lng')],
        'sameAs' => ['https://www.instagram.com/'.config('firma.instagram').'/'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
</head>
<body class="@yield('govde')">
    <div class="loader" aria-hidden="true">
        <div class="loader-mark">@include('partials.logo-isaret')</div>
        <div class="loader-bar"><i></i></div>
    </div>

    @include('partials.ust')

    <main id="icerik">
        @yield('icerik')
    </main>

    @include('partials.alt')

    {{-- Sağ altta: yukarı çık + destek (WhatsApp / Ara) --}}
    <div class="fab" data-fab>
        <button type="button" class="fab-yukari" data-yukari aria-label="Yukarı çık"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
        <div class="fab-menu" id="fab-menu">
            @if (config('firma.whatsapp'))
                <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="fab-secenek fab-wa"><span class="fs-ikon">@include('partials.wa-ikon')</span><span><b>WhatsApp'tan yazın</b><small>Ruhsat, poliçe fotoğrafı gönderin</small></span></a>
            @endif
            <a href="tel:{{ config('firma.telefon_link') }}" class="fab-secenek fab-tel"><span class="fs-ikon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span><span><b>{{ config('firma.telefon') }}</b><small>Hemen arayın</small></span></a>
        </div>
        <button type="button" class="fab-destek" data-destek aria-expanded="false" aria-controls="fab-menu" aria-label="Destek: WhatsApp veya arama">
            <span class="fd-ac">@include('partials.wa-ikon')</span>
            <span class="fd-kapa"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
        </button>
    </div>

    {{-- Fare imleci: şemsiye ve yağmur (yalnızca fareli cihazlarda) --}}
    <div class="imlec" aria-hidden="true" data-imlec>
        <span class="imlec-nokta"></span>
        <span class="imlec-semsiye"><svg viewBox="0 0 48 48" width="34" height="34"><path d="M24 6C13 6 5 14 4 24c2.2-2.4 4.8-2.4 7 0 2.2-2.4 4.8-2.4 7 0 2-2.4 4-2.6 6-1 2-1.6 4-1.4 6 1 2.2-2.4 4.8-2.4 7 0 2.2-2.4 4.8-2.4 7 0C43 14 35 6 24 6z" fill="currentColor"/><path d="M24 23v14a4 4 0 0 1-8 0" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/><path d="M24 6V3" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg></span>
    </div>
    <canvas class="imlec-yagmur" aria-hidden="true" data-yagmur></canvas>

    {{-- Mobilde sabit Ara / WhatsApp çubuğu --}}
    <nav class="mobil-cubuk" aria-label="Hızlı iletişim">
        <a href="tel:{{ config('firma.telefon_link') }}" class="mc-ara"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>Ara</a>
        @if (config('firma.whatsapp'))
            <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="mc-wa">@include('partials.wa-ikon')WhatsApp</a>
        @endif
        <a href="{{ route('iletisim') }}#teklif" class="mc-teklif">Teklif al</a>
    </nav>

    <script src="{{ asset('js/site.js') }}?v=1.3.0" defer></script>
    @stack('scripts')
</body>
</html>
