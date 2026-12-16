<footer class="alt">
    <div class="kap">
        <div class="alt-cta">
            <div>
                <b>Teklifiniz 2 dakika uzağınızda.</b>
                <span>{{ config('firma.soz') }}</span>
            </div>
            <div class="alt-cta-d">
                <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-altin dugme-kucuk">Teklif al</a>
                @if (config('firma.whatsapp'))<a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="dugme dugme-wa dugme-kucuk">@include('partials.wa-ikon') WhatsApp</a>@endif
                <a href="tel:{{ config('firma.telefon_link') }}" class="dugme dugme-cizgi dugme-kucuk">{{ config('firma.telefon') }}</a>
            </div>
        </div>

        <div class="alt-izgara">
            <div class="alt-marka">
                @include('partials.logo')
                <p>{{ config('firma.unvan') }}. Karaman'da bireysel ve kurumsal sigorta.</p>
                <div class="alt-sosyal">
                    <a href="https://www.instagram.com/{{ config('firma.instagram') }}/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
                    @if (config('firma.whatsapp'))<a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp">@include('partials.wa-ikon')</a>@endif
                    <a href="tel:{{ config('firma.telefon_link') }}" aria-label="Ara"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></a>
                </div>
            </div>
            <div>
                <h4>Sigortalar</h4>
                <div class="alt-iki">
                    @foreach ($branslar as $s => $x)<a href="{{ route('brans', $s) }}">{{ $x['ad'] }}</a>@endforeach
                </div>
            </div>
            <div>
                <h4>Kurumsal</h4>
                <a href="{{ route('hasar') }}">Hasar destek</a>
                <a href="{{ route('sss') }}">Sık sorulan sorular</a>
                <a href="{{ route('kampanya') }}">Kampanya</a>
                <a href="{{ route('hakkimizda') }}">Hakkımızda</a>
                <a href="{{ route('iletisim') }}">İletişim</a>
            </div>
            <div>
                <h4>İletişim</h4>
                <p>{{ config('firma.adres') }}<br>{{ config('firma.ilce_il') }}</p>
                <p><a href="tel:{{ config('firma.telefon_link') }}" class="alt-tel">{{ config('firma.telefon') }}</a></p>
                <span class="acik-rozet acik-rozet-kucuk" data-acik-durum data-saatler='@json(config("firma.saat_kural"))'><i></i><b>—</b></span>
            </div>
        </div>

        <div class="alt-taban">
            <span>© {{ date('Y') }} {{ config('firma.ad') }}</span>
            <a href="{{ route('kvkk') }}">KVKK</a>
            @include('partials.dil')
            <a href="{{ config('firma.imza.1') }}" target="_blank" rel="noopener" class="imza">{{ config('firma.imza.0') }}</a>
        </div>
    </div>
</footer>
