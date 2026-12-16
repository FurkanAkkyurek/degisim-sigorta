<section class="bolum yorum-bolum">
    <div class="kap yorum-kap">
        <div class="yorum-sol">
            <p class="ust-baslik" data-belir>Google yorumları</p>
            <h2 class="buyuk" data-kelime>Memnun kaldıysanız, bize bir yıldız bırakın.</h2>
            <p class="bolum-aciklama" data-belir>Yorumunuz bir dakikanızı alır ama Karaman'da sigorta arayan birinin doğru acenteyi bulmasını sağlar.</p>
            <ol class="yorum-adim" data-belir>
                <li><b>1</b><span>Aşağıdaki düğmeye dokunun</span></li>
                <li><b>2</b><span>5 yıldızdan birini seçin</span></li>
                <li><b>3</b><span>Deneyiminizi birkaç cümleyle yazın</span></li>
            </ol>
            <div class="giris-dugmeler" data-belir>
                <a href="{{ config('yorumlar.yorum_link') }}" target="_blank" rel="noopener" class="dugme dugme-google" data-miknatis><span class="g-harf">G</span>Google'da yorum yaz <span class="ok">→</span></a>
                <a href="{{ config('yorumlar.google_link') }}" target="_blank" rel="noopener" class="dugme dugme-acik">Yorumları okuyun</a>
            </div>
        </div>
        <div class="yorum-sag" data-belir>
            <div class="g-kart">
                <div class="g-ust"><span class="g-logo">G</span><div><b>Karaman Değişim Sigorta</b><small>Google İşletme Profili</small></div></div>
                <div class="g-puan"><b>{{ config('yorumlar.google_puan') }}</b><span class="g-yildiz" data-yildiz-dolum>@for ($y = 1; $y <= 5; $y++)<i style="--n: {{ $y }}">★</i>@endfor</span><small>{{ config('yorumlar.google_sayi') }} yorum</small></div>
                <div class="g-taslak">
                    <span class="g-avatar">S</span>
                    <div><span class="g-yildiz g-yildiz-kucuk">@for ($y = 1; $y <= 5; $y++)<i style="--n: {{ $y }}">★</i>@endfor</span><p data-yazi="Teklifleri karşılaştırıp anlattılar, kaskomu aynı gün yaptırdım. Teşekkürler!"></p></div>
                </div>
                <small class="g-not">Taslak örnek — sizin yorumunuz burada görünebilir.</small>
                <div class="g-qr"><div data-qr="{{ config('yorumlar.yorum_link') }}"></div><span>Ofisimizde misiniz? Kameranızla okutun, doğrudan yorum sayfası açılsın.</span></div>
            </div>
            @if (count(config('yorumlar.liste')))
                <div class="yorumlar">
                    @foreach (config('yorumlar.liste') as $y)
                        <figure class="yorum"><span class="yildizlar" style="--p: {{ ($y['puan'] ?? 5) * 20 }}%"></span><blockquote>{{ $y['metin'] }}</blockquote><figcaption><b>{{ $y['ad'] }}</b>@isset($y['brans'])<span>{{ $y['brans'] }}</span>@endisset</figcaption></figure>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
