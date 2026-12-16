@extends('layouts.app')
@section('baslik', 'Hakkımızda | Değişim Sigorta Karaman')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'Hakkımızda', 'alt' => config('firma.unvan').'. Karaman Kirişçi Mahallesi\'ndeki ofisimizden bireysel ve kurumsal sigorta hizmeti veriyoruz.'])

<section class="bolum">
    <div class="kap ikili">
        <figure class="hak-foto" data-belir>
            <img src="{{ gorsel('ekip', 1400) }}" alt="Değişim Sigorta ekibi ve ofisi" data-paralaks>
        </figure>
        <div class="yazi" data-belir>
            <h2 class="orta" data-kelime>{{ config('firma.soz') }}</h2>
            <p>Değişim Sigorta, Karaman'da sigorta aracılık hizmeti veren bir acentedir. Trafik ve kaskodan DASK ve konuta, sağlıktan işyeri, inşaat ve nakliyat poliçelerine kadar bireysel ve kurumsal müşterilerimizin tüm sigorta ihtiyaçlarıyla ilgileniyoruz.</p>
            <p>Amacımız, poliçe seçerken yalnızca fiyata değil, teminata da bakmanızı sağlamak. Birden çok sigorta şirketinin tekliflerini yan yana koyuyor, farkları sade bir dille anlatıyor ve kararı size bırakıyoruz.</p>
            <p>Somut olarak: ruhsat fotoğrafınızla teklif hazırlarız, her şirketin taksit seçeneklerini ayrı gösteririz, poliçe bitmeden sizi arar ve hasar dosyanızı eksper raporuna kadar takip ederiz.</p>
        </div>
    </div>
</section>

<section class="bolum bolum-beyaz">
    <div class="kap">
        <p class="ust-baslik" data-belir>Değerlerimiz</p>
        <ul class="degerler degerler-genis" data-belir>
            @foreach (config('firma.degerler') as $d)
                <li><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12.5l4.2 4.2L19 7"/></svg>{{ $d }}</li>
            @endforeach
        </ul>
    </div>
</section>
@include('partials.noron')
@include('partials.yorumlar')
@endsection
