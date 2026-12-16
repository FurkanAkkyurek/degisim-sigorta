<section class="bolum bolum-beyaz">
    <div class="kap yorum-kap">
        <div class="yorum-sol">
            <p class="ust-baslik" data-belir>Müşteri yorumları</p>
            <h2 class="buyuk" data-kelime>Bizi bir de onlardan dinleyin.</h2>
            <a href="{{ config('yorumlar.google_link') }}" target="_blank" rel="noopener" class="google-puan" data-belir>
                <b data-sayac-ondalik="{{ config('yorumlar.google_puan') }}">{{ config('yorumlar.google_puan') }}</b>
                <span class="yildizlar" style="--p: {{ (float) str_replace(',', '.', config('yorumlar.google_puan')) / 5 * 100 }}%" aria-label="5 üzerinden {{ config('yorumlar.google_puan') }}"></span>
                <small>Google'da {{ config('yorumlar.google_sayi') }} yorum · Tümünü okuyun →</small>
            </a>
        </div>
        <div class="yorum-sag">
            @if (count(config('yorumlar.liste')))
                <div class="yorumlar">
                    @foreach (config('yorumlar.liste') as $y)
                        <figure class="yorum" data-belir>
                            <span class="yildizlar" style="--p: {{ ($y['puan'] ?? 5) * 20 }}%"></span>
                            <blockquote>{{ $y['metin'] }}</blockquote>
                            <figcaption><b>{{ $y['ad'] }}</b>@isset($y['brans'])<span>{{ $y['brans'] }}</span>@endisset</figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="yorum-bos" data-belir>
                    <p>Değişim Sigorta'dan hizmet aldınız mı? Deneyiminizi Google'da paylaşın; yorumunuz başka Karamanlıların doğru poliçeyi seçmesine yardım eder.</p>
                    <a href="{{ config('yorumlar.google_link') }}" target="_blank" rel="noopener" class="dugme">Google'da yorum yaz <span class="ok">→</span></a>
                </div>
            @endif
        </div>
    </div>
</section>
