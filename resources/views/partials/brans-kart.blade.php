<article class="kart" data-belir data-egim>
    <a href="{{ route('brans', $s) }}" class="kart-gorsel" tabindex="-1" aria-hidden="true">
        <img src="{{ gorsel($x['gorsel'], 900) }}" alt="" loading="lazy">
        <span class="kart-ikon">@include('partials.ikon', ['ad' => $x['ikon']])</span>
        <span class="kart-etiket">{{ $x['etiket'] }}</span>
    </a>
    <div class="kart-govde">
        <h3><a href="{{ route('brans', $s) }}" class="kart-baslik">{{ $x['ad'] }}</a></h3>
        <p>{{ $x['kisa'] }}</p>
        <div class="kart-dugmeler">
            <a href="{{ route('iletisim') }}?brans={{ $s }}#teklif" data-brans="{{ $s }}" class="kart-teklif">Teklif al</a>
            <a href="{{ route('brans', $s) }}" class="kart-ok" aria-label="{{ $x['ad'] }} ayrıntıları">→</a>
        </div>
    </div>
</article>
