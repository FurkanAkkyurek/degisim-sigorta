<section class="kampanya-tanitim">
    <div class="kap kt-ic">
        <div class="kt-metin">
            <p class="ust-baslik ust-baslik-acik" data-belir>Kampanya</p>
            <h2 class="buyuk" data-kelime>{{ config('oyun.baslik') }}</h2>
            <p class="giris-alt" data-belir>{{ config('oyun.aciklama') }}</p>
            <a href="{{ route('kampanya') }}" class="dugme dugme-altin" data-belir data-miknatis>Oyuna başla <span class="ok">→</span></a>
        </div>
        <a href="{{ route('kampanya') }}" class="kt-yol" aria-label="Oyuna başla">
            <span class="kt-serit"></span><span class="kt-serit kt-serit-2"></span>
            <span class="kt-engel kt-e1"></span><span class="kt-engel kt-e2"></span><span class="kt-engel kt-e3"></span>
            <span class="kt-arac"></span>
            <span class="kt-bitis">BİTİŞ</span>
        </a>
    </div>
</section>
