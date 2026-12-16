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
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=1.1.1">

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

    <script src="{{ asset('js/site.js') }}?v=1.1.1" defer></script>
    @stack('scripts')
</body>
</html>
