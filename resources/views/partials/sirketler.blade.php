@if (count(config('sirketler')))
<section class="sirketler" aria-label="Anlaşmalı sigorta şirketleri">
    <div class="kap"><p class="ust-baslik">Anlaşmalı sigorta şirketlerimiz</p></div>
    <div class="sirket-serit">
        <div class="sirket-ic">
            @for ($t = 0; $t < 2; $t++)
                @foreach (config('sirketler') as $f)
                    <span class="sirket"><img src="{{ asset('img/'.$f['logo']) }}" alt="{{ $f['ad'] }}" loading="lazy"></span>
                @endforeach
            @endfor
        </div>
    </div>
</section>
@endif
