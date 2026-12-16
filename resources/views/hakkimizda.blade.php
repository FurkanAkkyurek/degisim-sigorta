@extends('layouts.app')
@section('baslik', 'Hakkımızda | Değişim Sigorta Karaman')
@section('aciklama', 'Karaman Değişim Sigorta ve Aracılık Hizmetleri: trafik, kasko, DASK, konut, sağlık, işyeri, inşaat ve nakliyat sigortasında karşılaştırmalı teklif.')

@section('icerik')
<section class="sayfa-bas hak-bas">
    <svg class="ipek" data-ipek viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap sayfa-bas-ic">
        <nav class="iz" aria-label="Sayfa yolu" data-giris="1"><a href="{{ route('anasayfa') }}">Ana sayfa</a><span>/</span><b>Hakkımızda</b></nav>
        <h1 class="dev" data-kelime>{{ config('firma.soz') }}</h1>
        <p class="giris-alt" data-giris="3">{{ config('firma.unvan') }}. Karaman Kirişçi'deki ofisimizden bireysel ve kurumsal müşterilerimize sigorta aracılık hizmeti veriyoruz.</p>
    </div>
</section>

<section class="hak-sayilar">
    <div class="kap hs-ic">
        <div class="hs" data-belir><b data-rulo="9">9</b><span>sigorta branşı</span></div>
        <div class="hs" data-belir><b data-rulo="1">1</b><span>numara: 444 88 49</span></div>
        <div class="hs" data-belir><b data-rulo="7/24">7/24</b><span>WhatsApp'tan ulaşın</span></div>
        <div class="hs" data-belir><b data-rulo="0">0</b><span>teklif ücreti</span></div>
    </div>
</section>

<section class="bolum">
    <div class="kap ikili hak-hikaye">
        <figure class="hak-foto" data-belir data-perde>
            <img src="{{ gorsel('danisman', 1400) }}" alt="Sigorta danışmanı ile görüşme" data-paralaks>
            <figcaption class="biz-rozet"><b>Kirişçi, Karaman</b><span>Mezbaha Cd. No: 27/A</span></figcaption>
        </figure>
        <div class="yazi" data-belir>
            <p class="ust-baslik">Biz kimiz</p>
            <h2 class="orta" data-kelime>Sigortayı anlaşılır kılmak için buradayız.</h2>
            <p>Değişim Sigorta, Karaman'da sigorta aracılık hizmeti veren bir acentedir. Trafik ve kaskodan DASK ve konuta, sağlıktan işyeri, inşaat ve nakliyat poliçelerine kadar bireysel ve kurumsal müşterilerimizin tüm sigorta ihtiyaçlarıyla ilgileniyoruz.</p>
            <p>Poliçe seçerken yalnızca fiyata değil teminata da bakmanızı istiyoruz. Bu yüzden teklifleri yan yana koyar, farkları sade bir dille anlatır, kararı size bırakırız.</p>
            <p>Ruhsat fotoğrafınızla teklif hazırlar, her şirketin taksit seçeneklerini ayrı gösterir, poliçe bitmeden sizi arar ve hasar dosyanızı sonuna kadar takip ederiz.</p>
        </div>
    </div>
</section>

<section class="bolum bolum-beyaz">
    <div class="kap">
        <div class="bolum-bas bolum-bas-yatay">
            <div><p class="ust-baslik" data-belir>Değerlerimiz</p><h2 class="buyuk" data-kelime>Bize neden güvenebilirsiniz?</h2></div>
        </div>
        <div class="degerler-izgara">
            @foreach ([['shield', 'Ulaşılabilir', 'Telefon, WhatsApp ya da ofis: hangisi kolaysa oradan ulaşın.'], ['heart', 'Bilgili', 'Teminatları ve şartları sade bir dille anlatırız.'], ['house', 'Sorumluluk sahibi', 'Poliçe kesildikten sonra da yenileme ve hasarda yanınızdayız.'], ['crane', 'Operasyonel gücü yüksek', 'Teklif, poliçe ve hasar işlemlerini hızlı yürütürüz.'], ['family', 'Temsil gücü yüksek', 'Hasarda ve itirazlarda hakkınızı savunuruz.'], ['truck', 'Güçlü şirketlerin temsilcisi', 'Birden çok sigorta şirketinin teklifini tek yerden alırsınız.']] as [$ik, $b, $a])
                <article class="deger" data-belir><span>@include('partials.ikon', ['ad' => $ik])</span><h3>{{ $b }}</h3><p>{{ $a }}</p></article>
            @endforeach
        </div>
    </div>
</section>

<section class="bolum">
    <div class="kap ikili">
        <div class="biz-anim" data-belir>@include('partials.kiyas')</div>
        <div>
            <p class="ust-baslik" data-belir>Nasıl çalışırız</p>
            <h2 class="buyuk" data-kelime>Dört adımda yanınızdayız.</h2>
            <ol class="zaman-cizgisi hak-zaman">
                <li><h3>Dinleriz</h3><p>İhtiyacınızı, bütçenizi ve önceliklerinizi öğreniriz.</p></li>
                <li><h3>Karşılaştırırız</h3><p>Birden çok şirketten aynı teminatlarla teklif alırız.</p></li>
                <li><h3>Anlatırız</h3><p>Farkları, taksitleri ve istisnaları sade bir dille gösteririz.</p></li>
                <li><h3>Takip ederiz</h3><p>Yenilemede ararız, hasarda dosyanızı sonuna kadar izleriz.</p></li>
            </ol>
        </div>
    </div>
</section>

@include('partials.yorumlar')
@include('partials.teklif-bolum')
@endsection
