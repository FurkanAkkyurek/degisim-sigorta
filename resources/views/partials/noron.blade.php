{{-- Nöron ağı: ortada Değişim Sigorta logosu, dallarda hizmetler ya da "neden biz" maddeleri.
     Parametreler (hepsi isteğe bağlı): $noronUst, $noronBaslik, $noronAciklama,
     $noronDugumler = [['ikon' => ..., 'ad' => ..., 'kisa' => ..., 'link' => null], ...] --}}
@php($noronDugumler = $noronDugumler ?? array_map(fn ($s) => ['ikon' => $branslar[$s]['ikon'], 'ad' => $branslar[$s]['ad'], 'kisa' => $branslar[$s]['kisa'], 'link' => route('brans', $s)], array_keys($branslar)))
<section class="noron-bolum" aria-label="{{ $noronBaslik ?? 'Tek merkez, tüm branşlar.' }}">
    <div class="kap noron-bas">
        <p class="ust-baslik ust-baslik-acik" data-belir>{{ $noronUst ?? 'Ne yapıyoruz' }}</p>
        <h2 class="buyuk" data-kelime>{{ $noronBaslik ?? 'Tek merkez, tüm branşlar.' }}</h2>
        <p class="giris-alt" data-belir>{{ $noronAciklama ?? 'Bütün poliçeleriniz tek acentede, tek numarada. Bir branşın üzerine gelin, ne sunduğumuzu görün.' }}</p>
    </div>
    <div class="noron" data-noron>
        <canvas data-noron-tuval aria-hidden="true"></canvas>
        <div class="noron-merkez">
            <span class="noron-logo">@include('partials.logo-isaret')</span>
            <b>Değişim Sigorta</b>
            <span>{{ config('firma.soz') }}</span>
        </div>
        @foreach ($noronDugumler as $d)
            @if (! empty($d['link']))
                <a href="{{ $d['link'] }}" class="noron-dugum" data-dugum>
            @else
                <span class="noron-dugum" data-dugum tabindex="0">
            @endif
                <span class="dugum-ikon">@include('partials.ikon', ['ad' => $d['ikon']])</span>
                <span class="dugum-yazi"><b>@if (! empty($d['mobil']))<span class="ad-uzun">{{ $d['ad'] }}</span><span class="ad-kisa">{{ $d['mobil'] }}</span>@else{{ $d['ad'] }}@endif</b><small>{{ $d['kisa'] }}</small></span>
            @if (! empty($d['link']))</a>@else</span>@endif
        @endforeach
    </div>
</section>
