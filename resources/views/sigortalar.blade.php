@extends('layouts.app')
@section('baslik', 'Tüm Sigorta Çözümleri | Değişim Sigorta Karaman')
@section('aciklama', 'Trafik, kasko, DASK, konut, sağlık, hayat, işyeri, inşaat ve nakliyat sigortası. Karaman Değişim Sigorta ile karşılaştırmalı teklif alın.')
@section('govde', 'sayfa-acik')

@section('icerik')
{{-- Kaset rafı: hizmetler eğri bir raf üzerinde --}}
<section class="raf-bolum" data-raf>
    <div class="raf-arka" aria-hidden="true"><span>SİGORTA</span><span>ÇÖZÜMLERİ</span></div>
    <div class="kap raf-bas">
        <nav class="iz iz-koyu" aria-label="Sayfa yolu"><a href="{{ route('anasayfa') }}">Ana sayfa</a><span>/</span><b>Sigortalar</b></nav>
        <h1 class="dev dev-orta" data-kelime>Tüm sigorta çözümleri</h1>
    </div>

    <div class="raf" data-raf-sahne>
        @foreach ($branslar as $s => $x)
            <button type="button" class="kaset" data-kaset="{{ $s }}" aria-label="{{ $x['ad'] }}">
                <span class="kaset-sirt"><i>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</i><b>{{ $x['ad'] }}</b><em>DEĞİŞİM</em></span>
                <span class="kaset-kapak">
                    <img src="{{ gorsel($x['gorsel'], 700) }}" alt="" loading="lazy">
                    <span class="kapak-ust"><span>DEĞİŞİM SİGORTA</span><span>{{ $x['etiket'] }}</span></span>
                    <span class="kapak-ad">{{ $x['ad'] }}</span>
                    <span class="kapak-ikon">@include('partials.ikon', ['ad' => $x['ikon']])</span>
                </span>
            </button>
        @endforeach
        <div class="raf-zemin" aria-hidden="true"></div>
    </div>

    <div class="kap raf-bilgi">
        @foreach ($branslar as $s => $x)
            <div class="raf-detay" data-raf-detay="{{ $s }}" @if (! $loop->first) hidden @endif>
                <h2>{{ $x['ad'] }}</h2>
                <p>{{ $x['kisa'] }}</p>
                <div class="giris-dugmeler">
                    <a href="{{ route('brans', $s) }}" class="dugme">İncele <span class="ok">→</span></a>
                    <a href="{{ route('iletisim') }}?brans={{ $s }}#teklif" data-brans="{{ $s }}" class="dugme dugme-acik">Teklif al</a>
                </div>
            </div>
        @endforeach
        <div class="raf-kontrol">
            <button type="button" data-raf-onceki aria-label="Önceki"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-raf-sonraki aria-label="Sonraki"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
        <div class="raf-zaman" role="tablist">
            @foreach ($branslar as $s => $x)
                <button type="button" role="tab" data-raf-git="{{ $loop->index }}"><i></i><span>{{ $x['ad'] }}</span></button>
            @endforeach
        </div>
    </div>
</section>

@include('partials.noron')

<section class="bolum">
    <div class="kap">
        <div class="kartlar">
            @foreach ($branslar as $s => $x)
                @include('partials.brans-kart', ['s' => $s, 'x' => $x, 'i' => $loop->iteration])
            @endforeach
        </div>
    </div>
</section>

<section class="bolum bolum-beyaz">
    <div class="kap tablo-kap">
        <div>
            <p class="ust-baslik" data-belir>Kısa rehber</p>
            <h2 class="buyuk" data-kelime>Hangisi zorunlu?</h2>
        </div>
        <div class="tablo" data-belir>
            <div class="tablo-satir tablo-bas"><span>Sigorta</span><span>Durum</span><span>Neyi korur</span></div>
            <div class="tablo-satir"><span>Trafik</span><span><b class="durum">Zorunlu</b></span><span>Karşı tarafa verdiğiniz zararı</span></div>
            <div class="tablo-satir"><span>DASK</span><span><b class="durum">Zorunlu</b></span><span>Konutun binasını depreme karşı</span></div>
            <div class="tablo-satir"><span>Kasko</span><span><b class="durum durum-mavi">İsteğe bağlı</b></span><span>Kendi aracınızı</span></div>
            <div class="tablo-satir"><span>Konut</span><span><b class="durum durum-mavi">İsteğe bağlı</b></span><span>Bina ve eşyayı yangın, su, hırsızlığa karşı</span></div>
            <div class="tablo-satir"><span>Sağlık</span><span><b class="durum durum-mavi">İsteğe bağlı</b></span><span>Özel hastane tedavi giderlerini</span></div>
        </div>
    </div>
</section>
@endsection
