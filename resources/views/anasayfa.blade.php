@extends('layouts.app')

@section('baslik', 'Değişim Sigorta | Karaman Sigorta Acentesi — Trafik, Kasko, DASK, Sağlık')
@section('govde', 'sayfa-ana')

@section('icerik')
{{-- ============ GİRİŞ SLIDER'I ============ --}}
<section class="slider" data-slider aria-roledescription="carousel" aria-label="Öne çıkanlar">
    <h1 class="sr">Değişim Sigorta — Karaman sigorta acentesi: trafik, kasko, DASK, konut, sağlık</h1>
    <div class="slaytlar">
        @foreach (config('slider') as $sl)
            <article class="slayt {{ $loop->iteration === 1 ? 'aktif' : '' }}" data-slayt data-one="{{ implode(',', $sl['one']) }}" aria-label="{{ $loop->iteration }} / {{ count(config('slider')) }}">
                <div class="slayt-foto"><img src="{{ gorsel($sl['gorsel'], 2000) }}" alt="" @if ($loop->iteration > 1) loading="lazy" @endif></div>
                <div class="kap slayt-ic">
                    <p class="slayt-ust"><span class="nokta"></span>{{ $sl['ust'] }}</p>
                    <h2 class="dev slayt-baslik">{{ $sl['baslik'] }}</h2>
                    <p class="slayt-alt">{{ $sl['alt'] }}</p>
                    <div class="giris-dugmeler">
                        <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-altin">Ücretsiz teklif al <span class="ok">→</span></a>
                        <a href="{{ route('brans', $sl['link']) }}" class="dugme dugme-cizgi">{{ $branslar[$sl['link']]['ad'] }}</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>

    {{-- Uçuşan sigorta türleri --}}
    <div class="ucanlar" data-ucanlar>
        @foreach ($branslar as $s => $x)
            <a href="{{ route('brans', $s) }}" class="ucan" data-ucan="{{ $s }}">
                @include('partials.ikon', ['ad' => $x['ikon']])<span>{{ $x['ad'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="kap slider-alt">
        <div class="slider-cubuklar" role="tablist">
            @foreach (config('slider') as $sl)
                <button type="button" role="tab" data-git="{{ $loop->index }}" class="{{ $loop->iteration === 1 ? 'aktif' : '' }}"><i><b></b></i><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $sl['ust'] }}</span></button>
            @endforeach
        </div>
        <div class="slider-oklar">
            <button type="button" data-onceki aria-label="Önceki"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-sonraki aria-label="Sonraki"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>
</section>

{{-- ============ HIZLI İLETİŞİM ŞERİDİ ============ --}}
<section class="hizli">
    <div class="kap hizli-ic">
        <p class="hizli-soz">“{{ config('firma.soz') }}”</p>
        <div class="hizli-dugmeler">
            <a href="tel:{{ config('firma.telefon_link') }}" class="h-kart"><small>Hemen arayın</small><b>{{ config('firma.telefon') }}</b></a>
            @if (config('firma.whatsapp'))
                <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="h-kart"><small>WhatsApp · 7/24</small><b>Mesaj yazın</b></a>
            @endif
            <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('firma.lat') }},{{ config('firma.lng') }}" target="_blank" rel="noopener" class="h-kart"><small>Kirişçi, Karaman</small><b>Yol tarifi</b></a>
        </div>
    </div>
</section>

{{-- ============ BRANŞLAR ============ --}}
<section class="bolum">
    <div class="kap">
        <div class="bolum-bas">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Sigortalarımız</p>
            <h2 class="buyuk" data-kelime>Aracınızdan evinize, işyerinizden yükünüze. Tek acente, dokuz branş.</h2>
            <p class="bolum-aciklama" data-belir>Zorunlu poliçelerden isteğe bağlı güvencelere kadar tüm sigorta işlemlerinizi tek yerden yürütüyoruz. Her branşta birden çok şirketten teklif alıp karşılaştırıyoruz.</p>
        </div>
        <div class="kartlar">
            @foreach ($branslar as $s => $x)
                @include('partials.brans-kart', ['s' => $s, 'x' => $x, 'i' => $loop->iteration])
            @endforeach
        </div>
    </div>
</section>

{{-- ============ BİZ KİMİZ ============ --}}
<section class="bolum bolum-beyaz">
    <div class="kap biz">
        <figure class="biz-foto" data-belir>
            <img src="{{ gorsel('danisman', 1400) }}" alt="Sigorta danışmanlığı görüşmesi" loading="lazy" data-paralaks>
            <figcaption class="biz-rozet"><b>444 88 49</b><span>Tek numara, hızlı çözüm</span></figcaption>
        </figure>
        <div class="biz-metin">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Biz kimiz</p>
            <h2 class="buyuk" data-kelime>{{ config('firma.soz') }}</h2>
            <p class="bolum-aciklama" data-belir>Değişim Sigorta, Karaman Kirişçi Mahallesi'ndeki ofisinden bireysel ve kurumsal müşterilerine sigorta aracılık hizmeti veriyor. Poliçeyi kestikten sonra da yanınızdayız: yenileme tarihini biz takip eder, hasar anında süreci sizinle birlikte yürütürüz.</p>
            <ul class="degerler" data-belir>
                @foreach (config('firma.degerler') as $d)
                    <li><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12.5l4.2 4.2L19 7"/></svg>{{ $d }}</li>
                @endforeach
            </ul>
            <a href="{{ route('hakkimizda') }}" class="bag" data-belir>Hakkımızda daha fazla →</a>
        </div>
    </div>
</section>

{{-- ============ ADIMLAR ============ --}}
<section class="bolum">
    <div class="kap adimlar-kap">
        <div class="adimlar-sol">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Teklif süreci</p>
            <h2 class="buyuk" data-kelime>Üç adımda poliçe.</h2>
            <p class="bolum-aciklama" data-belir>Evrak toplamakla uğraşmayın. Çoğu poliçe için birkaç bilgi yeterli; gerisini sistemden biz sorguluyoruz.</p>
            <a href="{{ route('iletisim') }}#teklif" class="dugme" data-belir>Teklif iste <span class="ok">→</span></a>
        </div>
        <ol class="adimlar">
            <li data-belir><span class="adim-no" data-rulo="01">01</span><div><h3>Bilgilerinizi iletin</h3><p>Telefonla, WhatsApp'tan, formla ya da ofisimize uğrayarak. Araç için ruhsat, konut için adres yeterli.</p></div></li>
            <li data-belir><span class="adim-no" data-rulo="02">02</span><div><h3>Teklifleri karşılaştıralım</h3><p>Farklı şirketlerin fiyat ve teminatlarını birlikte inceler, ihtiyacınıza uygun olanı seçeriz.</p></div></li>
            <li data-belir><span class="adim-no" data-rulo="03">03</span><div><h3>Poliçeniz hazır</h3><p>Poliçenizi düzenler, size iletiriz. Yenileme zamanı geldiğinde biz sizi ararız.</p></div></li>
        </ol>
    </div>
</section>

{{-- ============ INSTAGRAM ============ --}}
<section class="bolum bolum-lacivert insta">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap">
        <div class="bolum-bas-yatay">
            <div>
                <p class="rozet" data-belir><span class="nokta"></span> Instagram'da biz</p>
                <h2 class="buyuk" data-kelime>Duyurular, kampanyalar, ipuçları.</h2>
            </div>
            <a href="https://www.instagram.com/{{ config('firma.instagram') }}/" target="_blank" rel="noopener" class="dugme dugme-cizgi" data-belir>{{ '@'.config('firma.instagram') }} →</a>
        </div>
        <div class="insta-izgara">
            @foreach (config('instagram') as $g)
                <a href="{{ $g['link'] }}" target="_blank" rel="noopener" class="insta-kart" data-belir>
                    <img src="{{ asset('img/'.$g['dosya']) }}" alt="{{ $g['alt'] }}" loading="lazy">
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ KONUM ============ --}}
<section class="bolum">
    <div class="kap konum">
        <div class="konum-metin">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Ofisimiz</p>
            <h2 class="buyuk" data-kelime>Karaman'da, Kirişçi'de. Çayımız hep demli.</h2>
            <ul class="cta-bilgi cta-bilgi-acik" data-belir>
                <li><small>Adres</small><span>{{ config('firma.adres') }}, {{ config('firma.ilce_il') }}</span></li>
                <li><small>Telefon · WhatsApp</small><a href="tel:{{ config('firma.telefon_link') }}">{{ config('firma.telefon') }}</a></li>
                @foreach (config('firma.saatler') as [$gun, $saat])
                    <li><small>{{ $gun }}</small><span>{{ $saat }}</span></li>
                @endforeach
            </ul>
        </div>
        <div data-belir>@include('partials.harita')</div>
    </div>
</section>

{{-- ============ TEKLİF ============ --}}
<section class="cta">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap cta-ic">
        <div class="cta-sol">
            <p class="rozet" data-belir><span class="nokta"></span> Bize ulaşın</p>
            <h2 class="buyuk" data-kelime>{{ config('firma.soz2') }}</h2>
            <p class="giris-alt" data-belir>Formu doldurun, çalışma saatleri içinde sizi arayalım. Ya da doğrudan 444 88 49'u arayın, WhatsApp'tan yazın.</p>
        </div>
        <div class="cta-sag" data-belir>
            @include('partials.teklif-formu', ['branslar' => $branslar])
        </div>
    </div>
</section>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
@endpush
