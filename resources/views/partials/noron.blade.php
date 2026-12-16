{{-- Nöron ağı: ortada Değişim Sigorta, dallarda hizmetler --}}
<section class="noron-bolum" aria-label="Hizmetlerimiz">
    <div class="kap noron-bas">
        <p class="ust-baslik ust-baslik-acik" data-belir>Ne yapıyoruz</p>
        <h2 class="buyuk" data-kelime>Tek merkez, dokuz branş.</h2>
        <p class="giris-alt" data-belir>Bütün poliçeleriniz tek acentede, tek numarada. Bir branşın üzerine gelin, ne sunduğumuzu görün.</p>
    </div>
    <div class="noron" data-noron>
        <canvas data-noron-tuval aria-hidden="true"></canvas>
        <div class="noron-merkez">
            @include('partials.logo-isaret')
            <b>Değişim Sigorta</b>
            <span>{{ config('firma.soz') }}</span>
        </div>
        @foreach ($branslar as $s => $x)
            <a href="{{ route('brans', $s) }}" class="noron-dugum" data-dugum>
                <span class="dugum-ikon">@include('partials.ikon', ['ad' => $x['ikon']])</span>
                <span class="dugum-yazi"><b>{{ $x['ad'] }}</b><small>{{ $x['kisa'] }}</small></span>
            </a>
        @endforeach
    </div>
</section>
