@extends('layouts.app')
@section('baslik', 'Sık Sorulan Sorular | Değişim Sigorta Karaman')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'Sık sorulan sorular', 'alt' => 'Cevabını bulamadığınız soru için 444 88 49\'u arayın ya da WhatsApp\'tan yazın.'])
<section class="bolum">
    <div class="kap sss-kap">
        <div>
            <p class="ust-baslik" data-belir>{{ count(config('sss')) }} soru</p>
            <h2 class="buyuk" data-kelime>Teklif, poliçe ve hasar.</h2>
            @include('partials.soru-ikon')
            <a href="#teklif" class="dugme" data-belir>Teklif iste <span class="ok">→</span></a>
        </div>
        @include('partials.sss-liste', ['sorular' => config('sss')])
    </div>
</section>
<section class="bolum bolum-beyaz">
    <div class="kap iletisim-kap">
        <div>
            <p class="ust-baslik" data-belir>Hâlâ sorunuz mu var?</p>
            <h2 class="buyuk" data-kelime>Birlikte cevaplayalım.</h2>
        </div>
        <div>@include('partials.teklif-formu', ['branslar' => $branslar])</div>
    </div>
</section>
@endsection
