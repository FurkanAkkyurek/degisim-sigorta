<div class="harita" data-harita data-lat="{{ config('firma.lat') }}" data-lng="{{ config('firma.lng') }}" data-yorunge="1" data-balon="Buradayız!">
    <template data-ikon-sablon="car">@include('partials.ikon', ['ad' => 'car'])</template><template data-ikon-sablon="house">@include('partials.ikon', ['ad' => 'house'])</template><template data-ikon-sablon="heart">@include('partials.ikon', ['ad' => 'heart'])</template><template data-ikon-sablon="shop">@include('partials.ikon', ['ad' => 'shop'])</template>
    <div class="harita-alan" id="harita"></div>
    <div class="harita-kart">
        @include('partials.logo-isaret')
        <div>
            <b>{{ config('firma.ad') }}</b>
            <span>{{ config('firma.adres') }}, {{ config('firma.ilce_il') }}</span>
        </div>
    </div>
    <div class="harita-dugmeler">
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('firma.lat') }},{{ config('firma.lng') }}" target="_blank" rel="noopener">Yol tarifi</a>
        <a href="tel:{{ config('firma.telefon_link') }}">Ara</a>
        <a href="https://www.google.com/maps/search/?api=1&query={{ config('firma.lat') }},{{ config('firma.lng') }}" target="_blank" rel="noopener">Google'da aç</a>
    </div>
    <noscript><iframe src="https://maps.google.com/maps?q={{ config('firma.lat') }},{{ config('firma.lng') }}&z=17&output=embed" loading="lazy" title="Harita"></iframe></noscript>
</div>
