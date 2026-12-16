<a href="{{ route('brans', $s) }}" class="kart" data-belir>
    <div class="kart-gorsel">
        <img src="{{ gorsel($x['gorsel'], 900) }}" alt="{{ $x['ad'] }}" loading="lazy">
        <span class="kart-ikon">@include('partials.ikon', ['ad' => $x['ikon']])</span>
        <span class="kart-etiket">{{ $x['etiket'] }}</span>
    </div>
    <div class="kart-govde">
        <div class="kart-ust">
            <h3>{{ $x['ad'] }}</h3>
            <span class="kart-ok" aria-hidden="true">→</span>
        </div>
        <p>{{ $x['kisa'] }}</p>
    </div>
</a>
