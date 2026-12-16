<a href="{{ route('brans', $s) }}" class="kart" data-belir>
    <div class="kart-gorsel">
        <canvas class="noktalar" data-noktalar="{{ $x['ikon'] }}" aria-hidden="true"></canvas>
        <span class="kart-etiket">{{ $x['etiket'] }}</span>
    </div>
    <div class="kart-govde">
        <div class="kart-ust">
            <h3>{{ $x['ad'] }}</h3>
            <span class="kart-no">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</span>
        </div>
        <p>{{ $x['kisa'] }}</p>
        <div class="kart-satir"><span>Teklif</span><span>Aynı görüşmede</span></div>
        <div class="kart-satir"><span>Detay</span><span class="kart-ok">İncele →</span></div>
    </div>
</a>
