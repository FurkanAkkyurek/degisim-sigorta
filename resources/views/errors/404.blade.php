@extends('layouts.app', ['branslar' => config('branslar')])
@section('baslik', 'Sayfa bulunamadı | Değişim Sigorta')

@section('icerik')
<section class="sayfa-bas sayfa-404">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap sayfa-bas-ic">
        <span class="dev-404" data-rulo="404">404</span>
        <h1 class="dev dev-orta" data-kelime>Bu sayfa poliçede yok.</h1>
        <p class="giris-alt">Aradığınız adres taşınmış ya da hiç var olmamış olabilir.</p>
        <div class="giris-dugmeler"><a href="{{ route('anasayfa') }}" class="dugme dugme-beyaz">Ana sayfaya dön</a><a href="tel:{{ config('firma.telefon_link') }}" class="dugme dugme-cizgi">{{ config('firma.telefon') }}</a></div>
    </div>
</section>
@endsection
