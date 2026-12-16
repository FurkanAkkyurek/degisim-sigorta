@extends('layouts.app')
@section('baslik', 'Hasar Anında Ne Yapmalıyım? | Değişim Sigorta Karaman')
@section('aciklama', 'Trafik kazası, konut hasarı, deprem ve sağlık giderlerinde adım adım ne yapmanız gerektiği. Değişim Sigorta hasar hattı: 444 88 49.')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'Hasar anında ne yapmalıyım?', 'alt' => 'Sakin olun, bizi arayın. Dosyayı birlikte açar, süreci sonuna kadar takip ederiz.'])

<section class="hasar-acil">
    <div class="kap hasar-acil-ic">
        <a href="tel:112" class="acil acil-kirmizi" data-belir><small>Yaralı, yangın veya tehlike varsa</small><b>112</b><span>Acil çağrı</span></a>
        <a href="tel:{{ config('firma.telefon_link') }}" class="acil" data-belir><small>Hasar ihbarı ve destek</small><b>{{ config('firma.telefon') }}</b><span>Değişim Sigorta</span></a>
        @if (config('firma.whatsapp'))
            <a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="acil" data-belir><small>Fotoğraf ve tutanak gönderin</small><b>WhatsApp</b><span>444 88 49</span></a>
        @endif
    </div>
</section>

<section class="bolum">
    <div class="kap">
        <div class="hasar-sekmeler" data-sekmeler>
            <div class="sekme-dugmeler" role="tablist">
                <button type="button" role="tab" data-sekme="trafik" class="secili">@include('partials.ikon', ['ad' => 'car']) Trafik kazası</button>
                <button type="button" role="tab" data-sekme="konut">@include('partials.ikon', ['ad' => 'house']) Konut hasarı</button>
                <button type="button" role="tab" data-sekme="deprem">@include('partials.ikon', ['ad' => 'quake']) Deprem</button>
                <button type="button" role="tab" data-sekme="saglik">@include('partials.ikon', ['ad' => 'heart']) Sağlık</button>
                <button type="button" role="tab" data-sekme="isyeri">@include('partials.ikon', ['ad' => 'shop']) İşyeri</button>
            </div>

            <div class="sekme" data-sekme-icerik="trafik">
                <ol class="zaman-cizgisi">
                    <li><h3>Güvenliği sağlayın</h3><p>Yaralı varsa 112'yi arayın. Dörtlüleri yakın, reflektörü koyun, mümkünse araçları trafiği kapatmayacak yere çekin.</p></li>
                    <li><h3>Olay yerini fotoğraflayın</h3><p>Araçları yerinden oynatmadan önce genel görüntü, hasar noktaları, plakalar ve yol işaretlerini çekin.</p></li>
                    <li><h3>Kaza tespit tutanağını doldurun</h3><p>Yalnızca maddi hasar varsa karşı tarafla birlikte doldurup imzalayın. Yaralı varsa ya da anlaşamıyorsanız polis veya jandarmayı bekleyin.</p></li>
                    <li><h3>Belgeleri toplayın</h3><p>İki tarafın ehliyet, ruhsat ve poliçe bilgileri ile varsa tanık iletişim bilgilerini alın.</p></li>
                    <li><h3>Bizi arayın</h3><p>Tutanak ve fotoğrafları WhatsApp'tan gönderin. Hasar ihbarını sigorta şirketine biz iletir, eksper ve servis sürecini takip ederiz.</p></li>
                </ol>
            </div>
            <div class="sekme" data-sekme-icerik="konut" hidden>
                <ol class="zaman-cizgisi">
                    <li><h3>Kaynağı durdurun</h3><p>Su baskınında vanayı, yangın ya da elektrik arızasında sigortayı kapatın. Tehlike varsa 112'yi arayın.</p></li>
                    <li><h3>Hasarı belgeleyin</h3><p>Hasarlı alanları ve eşyaları temizlik yapmadan önce fotoğraflayın; hasarlı eşyaları eksper görene kadar atmayın.</p></li>
                    <li><h3>Hırsızlıkta tutanak alın</h3><p>Hırsızlık olduysa polise başvurup tutanak aldırın; çalınan eşyaların listesini çıkarın.</p></li>
                    <li><h3>Bizi arayın</h3><p>İhbarı birlikte yapalım. Poliçenizdeki acil yardım hizmetlerini (tesisatçı, çilingir, elektrikçi) sizin için çağıralım.</p></li>
                </ol>
            </div>
            <div class="sekme" data-sekme-icerik="deprem" hidden>
                <ol class="zaman-cizgisi">
                    <li><h3>Önce can güvenliği</h3><p>Hasarlı binaya yetkililer izin vermeden girmeyin. Acil durumda 112'yi arayın.</p></li>
                    <li><h3>Dışarıdan belgeleyin</h3><p>Güvenli mesafeden binadaki çatlak ve hasarları fotoğraflayın.</p></li>
                    <li><h3>DASK poliçe bilgilerinizi hazırlayın</h3><p>Poliçe numaranız elinizde değilse sorun değil; adres bilgilerinizle sorgulayabiliriz.</p></li>
                    <li><h3>Bizi arayın</h3><p>DASK hasar ihbarını birlikte yapalım. Konut sigortanız da varsa iki poliçe için süreci birlikte yürütelim.</p></li>
                </ol>
            </div>
            <div class="sekme" data-sekme-icerik="saglik" hidden>
                <ol class="zaman-cizgisi">
                    <li><h3>Anlaşmalı kurumu seçin</h3><p>Planlı tedavilerde önce bizi arayın; poliçenize uygun anlaşmalı hastaneleri söyleyelim.</p></li>
                    <li><h3>Provizyon isteyin</h3><p>Hastanede kimliğinizi göstererek sigortanız üzerinden işlem (provizyon) yapılmasını isteyin.</p></li>
                    <li><h3>Belgeleri saklayın</h3><p>Anlaşmasız kurumda ödeme yaptıysanız fatura, rapor ve reçeteleri saklayın.</p></li>
                    <li><h3>Bizi arayın</h3><p>Geri ödeme başvurusunu birlikte hazırlayalım, eksik belgeyi baştan tamamlayalım.</p></li>
                </ol>
            </div>
            <div class="sekme" data-sekme-icerik="isyeri" hidden>
                <ol class="zaman-cizgisi">
                    <li><h3>Zararı sınırlayın</h3><p>Yangın, su ya da hırsızlıkta önce güvenliği sağlayın; kalan malları korumaya alın.</p></li>
                    <li><h3>Resmi tutanak</h3><p>Yangında itfaiye raporu, hırsızlıkta polis tutanağı alın.</p></li>
                    <li><h3>Kayıtları hazırlayın</h3><p>Hasarlı demirbaş ve stoklar için fotoğraf, fatura ve stok kayıtlarını toplayın.</p></li>
                    <li><h3>Bizi arayın</h3><p>İhbarı yapar, eksper randevusunu ve dosya takibini üstleniriz.</p></li>
                </ol>
            </div>
        </div>
        <p class="kucuk-not">Bu sayfa genel bir rehberdir. Bildirim süreleri ve gerekli belgeler poliçe genel şartlarına göre değişir; hasarı mümkün olan en kısa sürede bize bildirin.</p>
    </div>
</section>

<section class="bolum bolum-beyaz">
    <div class="kap sss-kap">
        <div>
            <p class="ust-baslik" data-belir>Sorular</p>
            <h2 class="buyuk" data-kelime>Hasarla ilgili sık sorulanlar.</h2>
        </div>
        @include('partials.sss-liste', ['sorular' => [
            ['s' => 'Kaza sonrası aracımı hangi servise götürmeliyim?', 'c' => 'Kasko poliçenizin servis seçeneğine göre değişir (anlaşmalı ya da dilediğiniz servis). Bizi arayın; poliçenize uygun servisleri söyleyelim.'],
            ['s' => 'Karşı taraf kusurluysa ne olur?', 'c' => 'Hasarınız karşı tarafın trafik sigortasından karşılanır. Kasko poliçeniz varsa önce kaskodan ödenip karşı tarafa rücu edilebilir. Hangisinin sizin için uygun olduğunu birlikte değerlendiririz.'],
            ['s' => 'Hasar dosyam ne zaman sonuçlanır?', 'c' => 'Eksper raporu ve evrakların tamamlanmasına bağlıdır. Dosyanızı sigorta şirketi nezdinde biz takip eder, her aşamada size haber veririz.'],
        ]])
    </div>
</section>
@endsection
