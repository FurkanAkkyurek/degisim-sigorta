@php($sirketler = config('sirketler'))
@if (count($sirketler))
@php($yari = (int) ceil(count($sirketler) / 2))
<section class="sirketler sirketler-acik" aria-labelledby="sirketler-baslik">
    <div class="kap sirket-ust">
        <div>
            <p class="ust-baslik" data-belir>Çalıştığımız şirketler</p>
            <h2 class="buyuk" id="sirketler-baslik" data-kelime>{{ count($sirketler) }} güçlü şirket, tek teklif.</h2>
        </div>
        <div class="sirket-yan" data-belir>
            <p>Poliçenizi tek bir şirkete bağlamıyoruz. Hepsinden fiyat alır, teminatları yan yana koyar, en uygununu birlikte seçeriz.</p>
            <a href="#teklif" class="dugme dugme-altin" data-brans="kasko">Hepsinden teklif al <span class="ok">→</span></a>
        </div>
    </div>

    <div class="sirket-sahne" aria-hidden="true">
        <div class="sirket-merkez">
            <span class="sm-halka"></span><span class="sm-halka sm-h2"></span>
            <span class="sm-logo"><img src="{{ asset('img/favicon.svg') }}" alt=""></span>
        </div>
        @foreach ([array_slice($sirketler, 0, $yari), array_slice($sirketler, $yari)] as $n => $sira)
            <div class="sirket-serit {{ $n ? 'ters' : '' }}">
                <div class="sirket-ic">
                    @for ($t = 0; $t < 3; $t++)
                        @foreach ($sira as $f)
                            <span class="sirket" style="--r: {{ $f['renk'] ?? '#0b2a6b' }}">
                                @if (! empty($f['logo']))
                                    <span class="sirket-logo"><img src="{{ asset('img/'.$f['logo']) }}" alt="" loading="lazy" onerror="this.parentNode.textContent='{{ mb_substr($f['ad'], 0, 1) }}'"></span><b>{{ $f['ad'] }}</b>
                                @else
                                    <i>{{ mb_substr($f['ad'], 0, 1) }}</i><b>{{ $f['ad'] }}</b>
                                @endif
                            </span>
                        @endforeach
                    @endfor
                </div>
            </div>
        @endforeach
    </div>
    <ul class="sr">
        @foreach ($sirketler as $f)<li>{{ $f['ad'] }}</li>@endforeach
    </ul>
</section>
@endif
