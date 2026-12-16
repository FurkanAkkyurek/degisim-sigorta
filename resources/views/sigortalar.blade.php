@extends('layouts.app')
@section('baslik', 'Tüm Sigorta Çözümleri | Değişim Sigorta Karaman')
@section('aciklama', 'Trafik, kasko, DASK, konut, sağlık, hayat, işyeri, inşaat ve nakliyat sigortası. Karaman Değişim Sigorta ile karşılaştırmalı teklif alın.')
@section('govde', 'sayfa-acik')

@section('icerik')
{{-- Kaset rafı: hizmetler eğri bir raf üzerinde --}}
<section class="raf-bolum" data-raf>
    <div class="raf-arka" aria-hidden="true"><span>TÜM SİGORTA</span><span>ÇÖZÜMLERİ</span></div>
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

<section class="bolum bolum-beyaz rehber" data-rehber>
    <div class="kap rehber-ic">
        <div class="rehber-sol">
            <p class="ust-baslik" data-belir>Kısa rehber</p>
            <h2 class="buyuk" data-kelime>Size hangi sigorta lazım?</h2>
            <p class="bolum-aciklama" data-belir>Durumunuza uyanları seçin; zorunlu olanları ve size önerdiklerimizi işaretleyelim.</p>
            <div class="rehber-durum" data-belir>
                @foreach (config('rehber.durumlar') as $k => $dm)
                    <button type="button" data-rehber-durum="{{ $k }}" data-oner='@json($dm["oner"])' aria-pressed="false">@include('partials.ikon', ['ad' => $dm['ikon']]){{ $dm['ad'] }}</button>
                @endforeach
            </div>
            <div class="rehber-ozet" data-rehber-ozet hidden>
                <b><span data-rehber-sayi>0</span> sigorta öneriyoruz</b>
                <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-kucuk" data-rehber-teklif>Seçtiklerim için teklif al <span class="ok">→</span></a>
            </div>
        </div>
        <ul class="rehber-liste" data-belir>
            @foreach ($branslar as $s => $x)
                <li data-rehber-brans="{{ $s }}">
                    <span class="rl-ikon">@include('partials.ikon', ['ad' => $x['ikon']])</span>
                    <div class="rl-metin"><b>{{ $x['ad'] }}</b><small>{{ config('rehber.korur.'.$s) }}</small><em data-rehber-neden></em></div>
                    @if (in_array($s, config('rehber.zorunlu')))<span class="durum durum-zorunlu">Zorunlu</span>@else<span class="durum durum-mavi">İsteğe bağlı</span>@endif
                    <a href="{{ route('brans', $s) }}" class="rl-ok" aria-label="{{ $x['ad'] }}">→</a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
