<footer class="alt">
    <svg class="ipek ipek-alt" data-ipek viewBox="0 0 1440 420" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap">
        <div class="alt-ust">
            <div>
                @include('partials.logo')
                <p class="alt-soz">{{ config('firma.soz') }}</p>
                <p class="alt-not">{{ config('firma.unvan') }}. Karaman'da bireysel ve kurumsal sigorta işlemleriniz için tek adres.</p>
            </div>
            <a class="alt-tel" href="tel:{{ config('firma.telefon_link') }}">
                <small>Bize ulaşın</small>
                <span data-rulo="{{ config('firma.telefon') }}">{{ config('firma.telefon') }}</span>
            </a>
        </div>

        <div class="alt-sutunlar">
            <div>
                <h4>Sigortalar</h4>
                @foreach ($branslar as $s => $x)
                    <a href="{{ route('brans', $s) }}">{{ $x['ad'] }}</a>
                @endforeach
            </div>
            <div>
                <h4>Kurumsal</h4>
                <a href="{{ route('hasar') }}">Hasar destek</a>
                <a href="{{ route('sss') }}">Sık sorulan sorular</a>
                <a href="{{ route('kampanya') }}">Kampanya · Oyna, indirimi kap</a>
                <a href="{{ route('hakkimizda') }}">Hakkımızda</a>
                <a href="{{ route('iletisim') }}">İletişim</a>
                <a href="{{ route('kvkk') }}">KVKK aydınlatma metni</a>
            </div>
            <div>
                <h4>Adres</h4>
                <p>{{ config('firma.adres') }}<br>{{ config('firma.ilce_il') }}</p>
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('firma.lat') }},{{ config('firma.lng') }}" target="_blank" rel="noopener">Yol tarifi al →</a>
            </div>
            <div>
                <h4>Çalışma saatleri</h4>
                @foreach (config('firma.saatler') as [$gun, $saat])
                    <p class="saat"><span>{{ $gun }}</span><span>{{ $saat }}</span></p>
                @endforeach
                <a href="https://www.instagram.com/{{ config('firma.instagram') }}/" target="_blank" rel="noopener">Instagram · {{ '@'.config('firma.instagram') }}</a>
            </div>
        </div>

        <div class="alt-taban">
            <span>© {{ date('Y') }} {{ config('firma.ad') }}. Tüm hakları saklıdır.</span>
            <a href="{{ config('firma.imza.1') }}" target="_blank" rel="noopener">{{ config('firma.imza.0') }}</a>
        </div>
    </div>
</footer>
