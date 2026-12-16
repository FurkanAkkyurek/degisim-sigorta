@extends('layouts.app')
@section('baslik', 'Hakkımızda | Değişim Sigorta Karaman')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'Hakkımızda', 'alt' => config('firma.unvan').'. Karaman Kirişçi Mahallesi\'ndeki ofisimizden bireysel ve kurumsal sigorta hizmeti veriyoruz.'])

<section class="bolum">
    <div class="kap ikili">
        <figure class="hak-foto" data-belir>
            <img src="{{ gorsel('ofis', 1400) }}" alt="Sigorta danışmanlığı görüşmesi" data-paralaks>
        </figure>
        <div class="yazi" data-belir>
            <h2 class="orta" data-kelime>Sigortayı anlaşılır kılmak için buradayız.</h2>
            <p>Değişim Sigorta, Karaman'da sigorta aracılık hizmeti veren bir acentedir. Trafik ve kaskodan DASK ve konuta, sağlıktan işyeri, inşaat ve nakliyat poliçelerine kadar bireysel ve kurumsal müşterilerimizin tüm sigorta ihtiyaçlarıyla ilgileniyoruz.</p>
            <p>Amacımız, poliçe seçerken yalnızca fiyata değil, teminata da bakmanızı sağlamak. Birden çok sigorta şirketinin tekliflerini yan yana koyuyor, farkları sade bir dille anlatıyor ve kararı size bırakıyoruz.</p>
            <p>Poliçe kesildikten sonra da işimiz bitmiyor: yenileme tarihlerini takip ediyor, hasar anında sürecin her adımında yanınızda oluyoruz.</p>
        </div>
    </div>
</section>

<section class="bolum bolum-gri">
    <div class="kap">
        <div class="ozellikler">
            <article class="ozellik" data-belir><h3>Şeffaflık</h3><p>Teklifleri teminatlarıyla birlikte gösterir, neyin kapsanıp neyin kapsanmadığını açıkça söyleriz.</p></article>
            <article class="ozellik" data-belir><h3>Yakınlık</h3><p>Karaman merkezdeki ofisimizde yüz yüze, telefonda ya da mesajla — size hangisi kolaysa.</p></article>
            <article class="ozellik ozellik-mavi" data-belir><h3>Süreklilik</h3><p>Poliçeniz bitmeden haber veririz. Yıllar boyunca aynı ekip, aynı ilgi.</p><span class="ozellik-dev" data-rulo="{{ count($branslar) }} branş">{{ count($branslar) }} branş</span></article>
        </div>
    </div>
</section>
@endsection
