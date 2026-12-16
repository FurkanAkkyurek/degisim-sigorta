<header class="ust" data-ust>
    <div class="ust-ic kap">
        @include('partials.logo')

        <nav class="menu" aria-label="Ana menü">
            <div class="menu-acilir">
                <a href="{{ route('sigortalar') }}" class="{{ request()->routeIs('sigortalar', 'brans') ? 'aktif' : '' }}">Sigortalar <svg viewBox="0 0 12 12" width="10" height="10"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></a>
                <div class="mega">
                    @foreach ($branslar as $s => $x)
                        <a href="{{ route('brans', $s) }}"><span>{{ $x['ad'] }}</span><small>{{ $x['etiket'] }}</small></a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('hakkimizda') }}" class="{{ request()->routeIs('hakkimizda') ? 'aktif' : '' }}">Hakkımızda</a>
            <a href="{{ route('iletisim') }}" class="{{ request()->routeIs('iletisim') ? 'aktif' : '' }}">İletişim</a>
        </nav>

        <div class="ust-sag">
            <a href="tel:{{ config('firma.telefon_link') }}" class="ust-tel"><span class="nokta"></span>{{ config('firma.telefon') }}</a>
            <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-kucuk">Teklif al</a>
            <button class="menu-ac" type="button" aria-label="Menüyü aç" aria-expanded="false" data-menu-ac><i></i><i></i></button>
        </div>
    </div>

    <div class="mobil-menu" data-mobil-menu>
        <div class="kap">
            <p class="ufak">Sigortalar</p>
            <div class="mobil-branslar">
                @foreach ($branslar as $s => $x)
                    <a href="{{ route('brans', $s) }}">{{ $x['ad'] }}</a>
                @endforeach
            </div>
            <div class="mobil-alt">
                <a href="{{ route('hakkimizda') }}">Hakkımızda</a>
                <a href="{{ route('iletisim') }}">İletişim</a>
                <a href="tel:{{ config('firma.telefon_link') }}" class="dugme">Ara · {{ config('firma.telefon') }}</a>
            </div>
        </div>
    </div>
</header>
