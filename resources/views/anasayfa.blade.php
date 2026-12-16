@extends('layouts.app')

@section('baslik', 'Değişim Sigorta | Karaman Sigorta Acentesi — Trafik, Kasko, DASK, Sağlık')
@section('govde', 'sayfa-ana')

@section('icerik')
{{-- 1. GİRİŞ SLIDER'I --}}
<section class="slider" data-slider data-sure="2000" aria-roledescription="carousel" aria-label="Öne çıkanlar">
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
                        <a href="#teklif" data-brans="{{ $sl['link'] }}" class="dugme dugme-altin">Ücretsiz teklif al <span class="ok">→</span></a>
                        <a href="{{ route('brans', $sl['link']) }}" class="dugme dugme-cizgi">{{ $branslar[$sl['link']]['ad'] }}</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="ucanlar" data-ucanlar>
        @foreach ($branslar as $s => $x)
            <a href="{{ route('brans', $s) }}" class="ucan" data-ucan="{{ $s }}">@include('partials.ikon', ['ad' => $x['ikon']])<span>{{ $x['ad'] }}</span></a>
        @endforeach
    </div>
    <div class="kap slider-alt">
        <div class="slider-cubuklar" role="tablist">
            @foreach (config('slider') as $sl)
                <button type="button" role="tab" data-git="{{ $loop->index }}" class="{{ $loop->iteration === 1 ? 'aktif' : '' }}" aria-label="{{ $sl['ust'] }}"><i><b></b></i><span>{{ $sl['ust'] }}</span></button>
            @endforeach
        </div>
        <div class="slider-oklar">
            <button type="button" data-onceki aria-label="Önceki"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-sonraki aria-label="Sonraki"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>
</section>

{{-- 2. HIZLI İLETİŞİM --}}
<section class="hizli">
    <div class="kap hizli-ic">
        <p class="hizli-soz">“{{ config('firma.soz') }}”</p>
        <div class="hizli-dugmeler">
            <a href="tel:{{ config('firma.telefon_link') }}" class="h-kart"><small>Hemen arayın</small><b>{{ config('firma.telefon') }}</b></a>
            @if (config('firma.whatsapp'))
                <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="h-kart"><small>WhatsApp</small><b>Ruhsat fotoğrafı gönderin</b></a>
            @endif
            <a href="#teklif" class="h-kart"><small>2 dakikada</small><b>Online teklif</b></a>
        </div>
    </div>
</section>

{{-- 3. NE YAPIYORUZ — nöron ağı --}}
@include('partials.noron')

{{-- 4. SİGORTALAR — 6 kart --}}
<section class="bolum">
    <div class="kap">
        <div class="bolum-bas bolum-bas-yatay">
            <div>
                <p class="ust-baslik" data-belir>Sigortalar</p>
                <h2 class="buyuk" data-kelime>En çok tercih edilenler.</h2>
            </div>
            <a href="{{ route('sigortalar') }}" class="dugme dugme-acik" data-belir>Tüm Sigorta Çözümleri <span class="ok">→</span></a>
        </div>
        <div class="kartlar">
            @foreach (['trafik', 'kasko', 'dask', 'konut', 'saglik', 'isyeri'] as $s)
                @include('partials.brans-kart', ['s' => $s, 'x' => $branslar[$s], 'i' => $loop->iteration])
            @endforeach
        </div>
        <div class="tum-cozumler" data-belir>
            <a href="{{ route('sigortalar') }}" class="dugme">Tüm Sigorta Çözümleri <span class="ok">→</span></a>
            <span>Hayat, inşaat ve nakliyat dahil 9 branş</span>
        </div>
    </div>
</section>

{{-- 5. NEDEN DEĞİŞİM — somut faydalar --}}
<section class="bolum bolum-beyaz">
    <div class="kap biz">
        <figure class="biz-foto" data-belir data-perde>
            <img src="{{ gorsel('ekip', 1400) }}" alt="Değişim Sigorta ofisi" loading="lazy" data-paralaks>
            <figcaption class="biz-rozet"><b>444 88 49</b><span>Telefon ve WhatsApp</span></figcaption>
        </figure>
        <div class="biz-metin">
            <p class="ust-baslik" data-belir>Neden Değişim</p>
            <h2 class="buyuk" data-kelime>Size ne kazandırıyoruz?</h2>
            <ul class="faydalar">
                <li data-belir><span class="f-ikon">@include('partials.ikon', ['ad' => 'shield'])</span><div><h3>Tek listede karşılaştırma</h3><p>Aynı teminat için şirketlerin fiyatlarını yan yana görür, farkı bilerek seçersiniz.</p></div></li>
                <li data-belir><span class="f-ikon">@include('partials.ikon', ['ad' => 'car'])</span><div><h3>Fotoğrafla teklif</h3><p>Ruhsatın ya da eski poliçenin fotoğrafını WhatsApp'tan gönderin; evrak getirmenize gerek yok.</p></div></li>
                <li data-belir><span class="f-ikon">@include('partials.ikon', ['ad' => 'house'])</span><div><h3>Yenileme bizden</h3><p>Poliçe bitmeden arar, yeni teklifleri getiririz. Trafik ve DASK'ınız boşta kalmaz.</p></div></li>
                <li data-belir><span class="f-ikon">@include('partials.ikon', ['ad' => 'heart'])</span><div><h3>Hasar dosyası takibi</h3><p>İhbarı birlikte yapar, eksper ve servis sürecini sizin yerinize takip ederiz.</p></div></li>
            </ul>
            <a href="{{ route('hakkimizda') }}" class="bag" data-belir>Bizi tanıyın →</a>
        </div>
    </div>
</section>

{{-- 6. ADIMLAR --}}
<section class="bolum">
    <div class="kap adimlar-kap">
        <div class="adimlar-sol">
            <p class="ust-baslik" data-belir>Teklif süreci</p>
            <h2 class="buyuk" data-kelime>Üç adımda poliçe.</h2>
            <a href="#teklif" class="dugme" data-belir data-miknatis>Teklif iste <span class="ok">→</span></a>
        </div>
        <ol class="adimlar" data-adimlar>
            <li data-belir><span class="adim-no" data-rulo="01">01</span><div><h3>Bilgilerinizi iletin</h3><p>Formdan, telefonla ya da WhatsApp'tan. Araç için ruhsat, konut için adres yeterli.</p></div></li>
            <li data-belir><span class="adim-no" data-rulo="02">02</span><div><h3>Teklifleri karşılaştıralım</h3><p>Fiyat, teminat ve taksit seçeneklerini tek listede birlikte inceleriz.</p></div></li>
            <li data-belir><span class="adim-no" data-rulo="03">03</span><div><h3>Poliçeniz hazır</h3><p>Poliçenizi düzenleyip size iletiriz. Yenileme zamanı biz ararız.</p></div></li>
        </ol>
    </div>
</section>

{{-- 7. KAMPANYA --}}
@include('partials.kampanya-tanitim')

{{-- 8. YORUMLAR + ŞİRKETLER --}}
@include('partials.yorumlar')
@include('partials.sirketler')

{{-- 9. TEKLİF FORMU --}}
<section class="cta" id="teklif-bolum">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap cta-ic">
        <div class="cta-sol">
            <p class="ust-baslik ust-baslik-acik" data-belir>Ücretsiz teklif</p>
            <h2 class="buyuk" data-kelime>{{ config('firma.soz2') }}</h2>
            <ul class="cta-maddeler" data-belir>
                <li>Teklif almak ücretsiz, bağlayıcı değil</li>
                <li>Birden çok şirketten karşılaştırmalı fiyat</li>
                <li>Çalışma saatlerinde aynı gün dönüş</li>
            </ul>
        </div>
        <div class="cta-sag" data-belir>
            @include('partials.teklif-formu', ['branslar' => $branslar])
        </div>
    </div>
</section>

{{-- 10. SSS --}}
<section class="bolum">
    <div class="kap sss-kap">
        <div>
            <p class="ust-baslik" data-belir>Sık sorulanlar</p>
            <h2 class="buyuk" data-kelime>Aklınıza takılanlar.</h2>
            <a href="{{ route('sss') }}" class="bag" data-belir>Tüm sorular →</a>
        </div>
        @include('partials.sss-liste', ['sorular' => array_filter(config('sss'), fn ($q) => $q['ana'] ?? false)])
    </div>
</section>

{{-- 11. HASAR --}}
@include('partials.hasar-ozet')

{{-- 12. INSTAGRAM --}}
<section class="bolum bolum-lacivert insta">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap">
        <div class="bolum-bas-yatay">
            <div>
                <p class="ust-baslik ust-baslik-acik" data-belir>Instagram</p>
                <h2 class="buyuk" data-kelime>Bizi takip edin.</h2>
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

{{-- 13. OFİS --}}
<section class="bolum">
    <div class="kap konum">
        <div class="konum-metin">
            <p class="ust-baslik" data-belir>Ofisimiz</p>
            <h2 class="buyuk" data-kelime>Kirişçi, Karaman.</h2>
            <ul class="cta-bilgi cta-bilgi-acik" data-belir>
                <li><small>Adres</small><span>{{ config('firma.adres') }}</span></li>
                <li><small>Telefon · WhatsApp</small><a href="tel:{{ config('firma.telefon_link') }}">{{ config('firma.telefon') }}</a></li>
                @foreach (config('firma.saatler') as [$gun, $saat])
                    <li><small>{{ $gun }}</small><span>{{ $saat }}</span></li>
                @endforeach
            </ul>
        </div>
        <div data-belir>@include('partials.harita')</div>
    </div>
</section>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
@endpush
