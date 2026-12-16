<section class="sayfa-bas">
    <svg class="ipek" data-ipek viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true"></svg>
    <canvas class="giris-noktalar" data-alan-noktalar aria-hidden="true"></canvas>
    <div class="kap sayfa-bas-ic">
        <nav class="iz" aria-label="Sayfa yolu" data-giris="1"><a href="{{ route('anasayfa') }}">Ana sayfa</a>@isset($ust)<span>/</span><a href="{{ $ust[1] }}">{{ $ust[0] }}</a>@endisset<span>/</span><b>{{ $baslik }}</b></nav>
        <h1 class="dev dev-orta" data-kelime>{{ $baslik }}</h1>
        @isset($alt)<p class="giris-alt" data-giris="3">{{ $alt }}</p>@endisset
    </div>
</section>
