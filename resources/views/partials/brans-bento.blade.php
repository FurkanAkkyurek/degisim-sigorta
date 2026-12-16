{{-- Ana sayfa: öne çıkan 6 branş, bento düzeni --}}
<div class="bento">
    @foreach (['kasko', 'trafik', 'dask', 'konut', 'saglik', 'isyeri'] as $s)
        @php($x = $branslar[$s])
        <article class="bento-kart {{ $loop->first ? 'bento-buyuk' : '' }}" data-belir data-egim>
            <img src="{{ gorsel($x['gorsel'], $loop->first ? 1400 : 900) }}" alt="" loading="lazy">
            <div class="bento-ust">
                <span class="bento-ikon">@include('partials.ikon', ['ad' => $x['ikon']])</span>
                <span class="bento-etiket">{{ $x['etiket'] }}</span>
            </div>
            <div class="bento-alt">
                <span class="bento-no">0{{ $loop->iteration }}</span>
                <h3><a href="{{ route('brans', $s) }}" class="bento-baslik">{{ $x['ad'] }}</a></h3>
                <p>{{ $x['kisa'] }}</p>
                <ul class="bento-kapsam">
                    @foreach (array_slice($x['kapsam'], 0, 3) as $k)<li>{{ $k }}</li>@endforeach
                </ul>
                <div class="bento-dugmeler">
                    <a href="{{ route('iletisim') }}?brans={{ $s }}#teklif" data-brans="{{ $s }}" class="dugme dugme-altin dugme-kucuk">Teklif al</a>
                    <a href="{{ route('brans', $s) }}" class="bento-ok" aria-label="{{ $x['ad'] }} ayrıntıları">→</a>
                </div>
            </div>
        </article>
    @endforeach
</div>
