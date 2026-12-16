@extends('layouts.app')
@section('baslik', 'Sigortalar | Değişim Sigorta Karaman')
@section('aciklama', 'Trafik, kasko, DASK, konut, sağlık, hayat, işyeri, inşaat ve nakliyat sigortası. Karaman Değişim Sigorta ile karşılaştırmalı teklif alın.')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'Sigortalar', 'alt' => 'Dokuz branşta bireysel ve kurumsal poliçeler. Hepsinde birden çok şirketten karşılaştırmalı teklif.'])

<section class="bolum">
    <div class="kap">
        <div class="kartlar">
            @foreach ($branslar as $s => $x)
                @include('partials.brans-kart', ['s' => $s, 'x' => $x, 'i' => $loop->iteration])
            @endforeach
        </div>
    </div>
</section>

<section class="bolum bolum-gri">
    <div class="kap tablo-kap">
        <div>
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Kısa rehber</p>
            <h2 class="buyuk" data-kelime>Hangisi zorunlu, hangisi isteğe bağlı?</h2>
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
