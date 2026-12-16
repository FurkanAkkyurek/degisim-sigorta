@extends('layouts.app')
@section('baslik', $b['ad'].' Karaman | Değişim Sigorta')
@section('aciklama', 'Karaman '.mb_strtolower($b['ad']).': '.$b['kisa'].' Değişim Sigorta ile birden çok şirketten teklif alın. 444 88 49')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => $b['ad'], 'alt' => $b['kisa'], 'ust' => ['Sigortalar', route('sigortalar')]])

<section class="bolum">
    <div class="kap brans-kap">
        <div class="brans-metin">
            <figure class="brans-foto" data-belir>
                <img src="{{ gorsel($b['gorsel'], 1600) }}" alt="{{ $b['ad'] }}" data-paralaks>
                <canvas class="noktalar noktalar-foto" data-noktalar="{{ $b['ikon'] }}" aria-hidden="true"></canvas>
            </figure>

            <div class="yazi" data-belir>
                @foreach (explode("\n\n", $b['aciklama']) as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>

            <div class="liste-ikili">
                <div class="liste-kutu" data-belir>
                    <h3>Neleri kapsar?</h3>
                    <ul class="tik">
                        @foreach ($b['kapsam'] as $k)<li>{{ $k }}</li>@endforeach
                    </ul>
                    <p class="kucuk-not">Kapsam ve limitler sigorta şirketine ve seçtiğiniz pakete göre değişir; teklifte ayrıntılı gösterilir.</p>
                </div>
                <div class="liste-kutu liste-kutu-mavi" data-belir>
                    <h3>Teklif için gerekenler</h3>
                    <ol class="sirali">
                        @foreach ($b['gerekenler'] as $k)<li>{{ $k }}</li>@endforeach
                    </ol>
                    <a href="tel:{{ config('firma.telefon_link') }}" class="dugme dugme-beyaz">Hemen ara · {{ config('firma.telefon') }}</a>
                </div>
            </div>
        </div>

        <aside class="brans-yan">
            <div class="yapiskan">
                @include('partials.teklif-formu', ['branslar' => $branslar, 'secili' => $slug])
            </div>
        </aside>
    </div>
</section>

<section class="bolum bolum-gri">
    <div class="kap">
        <div class="bolum-bas bolum-bas-yatay">
            <h2 class="orta" data-kelime>Diğer sigortalar</h2>
            <a href="{{ route('sigortalar') }}" class="bag">Tümünü gör →</a>
        </div>
        <div class="kartlar kartlar-3">
            @foreach ($digerleri as $s => $x)
                @include('partials.brans-kart', ['s' => $s, 'x' => $x, 'i' => $loop->iteration])
            @endforeach
        </div>
    </div>
</section>
@endsection
