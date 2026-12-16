<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('baslik', config('firma.ad').' | '.config('firma.slogan'))</title>
    <meta name="description" content="@yield('aciklama', 'Karaman Değişim Sigorta: trafik, kasko, DASK, konut, sağlık, işyeri, inşaat ve nakliyat sigortasında birden çok şirketten karşılaştırmalı teklif. 444 88 49')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="{{ config('firma.ad') }}">
    <meta property="og:title" content="@yield('baslik', config('firma.ad'))">
    <meta property="og:image" content="{{ gorsel('yol', 1200) }}">
    <meta name="theme-color" content="#071a45">
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=1.2.0">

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

    <a class="fab-ara" href="tel:{{ config('firma.telefon_link') }}" aria-label="Hemen ara">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
        <span>{{ config('firma.telefon') }}</span>
    </a>

    {{-- Mobilde sabit Ara / WhatsApp çubuğu --}}
    <nav class="mobil-cubuk" aria-label="Hızlı iletişim">
        <a href="tel:{{ config('firma.telefon_link') }}" class="mc-ara"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>Ara</a>
        @if (config('firma.whatsapp'))
            <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="mc-wa"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.2 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>WhatsApp</a>
        @endif
        <a href="{{ route('iletisim') }}#teklif" class="mc-teklif">Teklif al</a>
    </nav>

    <script src="{{ asset('js/site.js') }}?v=1.2.0" defer></script>
    @stack('scripts')
</body>
</html>
