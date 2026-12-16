<header class="ust" data-ust>
    <div class="ust-ic kap">
        @include('partials.logo')

        <nav class="menu" aria-label="Ana menü">
            <div class="menu-acilir">
                <a href="{{ route('sigortalar') }}" class="{{ request()->routeIs('sigortalar', 'brans') ? 'aktif' : '' }}">Sigortalar <svg viewBox="0 0 12 12" width="10" height="10"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></a>
                <div class="mega">
                    @foreach ($branslar as $s => $x)
                        <a href="{{ route('brans', $s) }}">@include('partials.ikon', ['ad' => $x['ikon']])<span>{{ $x['ad'] }}</span><small>{{ $x['etiket'] }}</small></a>
                    @endforeach
                    <a href="{{ route('sigortalar') }}" class="mega-tum">Tüm sigorta çözümleri →</a>
                </div>
            </div>
            <a href="{{ route('hasar') }}" class="{{ request()->routeIs('hasar') ? 'aktif' : '' }}">Hasar Destek</a>
            <a href="{{ route('kampanya') }}" class="{{ request()->routeIs('kampanya') ? 'aktif' : '' }}">Kampanya <i class="menu-yeni">Oyun</i></a>
            <a href="{{ route('hakkimizda') }}" class="{{ request()->routeIs('hakkimizda') ? 'aktif' : '' }}">Hakkımızda</a>
            <a href="{{ route('iletisim') }}" class="{{ request()->routeIs('iletisim') ? 'aktif' : '' }}">İletişim</a>
        </nav>

        <div class="ust-sag">
            <a href="tel:{{ config('firma.telefon_link') }}" class="ust-tel"><span class="nokta"></span>{{ config('firma.telefon') }}</a>
            <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-kucuk">Teklif al</a>
            <button class="menu-ac" type="button" aria-label="Menüyü aç" aria-expanded="false" aria-controls="mobil-menu" data-menu-ac><i></i><i></i></button>
        </div>
    </div>
</header>

{{-- Mobil menü üst barın dışında: üst barın bulanıklık efekti menüyü sıkıştırmasın. --}}
<div class="mobil-menu" id="mobil-menu" data-mobil-menu>
    <div class="kap">
        <p class="ufak">Sigortalar</p>
        <div class="mobil-branslar">
            @foreach ($branslar as $s => $x)
                <a href="{{ route('brans', $s) }}">@include('partials.ikon', ['ad' => $x['ikon']]){{ $x['ad'] }}</a>
            @endforeach
        </div>
        <div class="mobil-alt">
            <a href="{{ route('hasar') }}">Hasar Destek</a>
            <a href="{{ route('kampanya') }}">Kampanya · Oyna, indirimi kap</a>
            <a href="{{ route('sss') }}">Sık sorulan sorular</a>
            <a href="{{ route('hakkimizda') }}">Hakkımızda</a>
            <a href="{{ route('iletisim') }}">İletişim</a>
            <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-altin">Ücretsiz teklif al</a>
        </div>
    </div>
</div>
