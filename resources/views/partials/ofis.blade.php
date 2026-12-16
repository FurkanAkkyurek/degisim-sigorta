<section class="ofis">
    <div class="kap ofis-ic">
        <div class="ofis-kart" data-belir>
            <p class="ust-baslik ust-baslik-acik">Ofisimiz</p>
            <h2 class="buyuk">Çayımız hazır, bekleriz.</h2>
            <span class="acik-rozet" data-acik-durum data-saatler='@json(config("firma.saat_kural"))'><i></i><b>—</b></span>
            <ul class="ofis-bilgi">
                <li><span>@include('partials.ikon', ['ad' => 'house'])</span><div><small>Adres</small><b>{{ config('firma.adres') }}</b><em>{{ config('firma.ilce_il') }}</em></div></li>
                <li><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><div><small>Çalışma saatleri</small>
                    @foreach (config('firma.saatler') as [$gun, $saat])<p class="saat" data-gun-satir="{{ $loop->index }}"><span>{{ $gun }}</span><span>{{ $saat }}</span></p>@endforeach
                </div></li>
            </ul>
            <div class="ofis-dugmeler">
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('firma.lat') }},{{ config('firma.lng') }}" target="_blank" rel="noopener" class="dugme dugme-altin">Yol tarifi al <span class="ok">→</span></a>
                <a href="tel:{{ config('firma.telefon_link') }}" class="dugme dugme-cizgi">{{ config('firma.telefon') }}</a>
            </div>
        </div>
        <div class="ofis-harita" data-belir>@include('partials.harita')</div>
    </div>
</section>
