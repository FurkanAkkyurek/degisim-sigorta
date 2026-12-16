<section class="bolum hasar-ozet">
    <div class="kap hasar-ozet-ic">
        <div>
            <p class="ust-baslik" data-belir>Hasar destek</p>
            <h2 class="buyuk" data-kelime>Hasar anında ne yapmalıyım?</h2>
            <p class="bolum-aciklama" data-belir>Sakin olun ve bizi arayın. Dosyayı birlikte açar, eksper ve servis sürecini sizin yerinize takip ederiz.</p>
            <ol class="hasar-mini" data-belir>
                <li><b>1</b>Güvenliği sağlayın, gerekirse 112</li>
                <li><b>2</b>Fotoğraf çekin, tutanak tutun</li>
                <li><b>3</b>444 88 49'u arayın</li>
            </ol>
            <div class="giris-dugmeler" data-belir>
                <a href="tel:{{ config('firma.telefon_link') }}" class="dugme">Hasar hattı · {{ config('firma.telefon') }}</a>
                <a href="{{ route('hasar') }}" class="dugme dugme-acik">Adım adım rehber <span class="ok">→</span></a>
            </div>
        </div>
        <div class="hasar-sahne" data-belir>@include('partials.kaza')</div>
    </div>
</section>
