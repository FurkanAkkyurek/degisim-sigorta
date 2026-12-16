@php($kategoriler = ['teklif' => 'Teklif', 'police' => 'Poliçe', 'hasar' => 'Hasar'])
<div class="sss" data-sss>
    <div class="sss-arac">
        <label class="sss-ara"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg><input type="search" placeholder="Sorunuzu yazın…" data-sss-ara aria-label="Sorularda ara"></label>
        <div class="sss-kat" role="tablist">
            <button type="button" class="secili" data-sss-kat="">Tümü</button>
            @foreach ($kategoriler as $k => $ad)<button type="button" data-sss-kat="{{ $k }}">{{ $ad }}</button>@endforeach
        </div>
    </div>
    <div class="sss-liste">
        @foreach ($sorular as $q)
            <div class="sss-oge" data-sss-oge data-kat="{{ $q['k'] ?? '' }}">
                <button type="button" class="sss-soru" aria-expanded="false"><span class="sss-no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="sss-metin">{{ $q['s'] }}</span><i aria-hidden="true"></i></button>
                <div class="sss-cevap"><div><p>{{ $q['c'] }}</p></div></div>
            </div>
        @endforeach
        <p class="sss-yok" data-sss-yok hidden>Bu aramaya uygun soru bulamadık. <a href="tel:{{ config('firma.telefon_link') }}">444 88 49</a>'u arayın, hemen cevaplayalım.</p>
    </div>
</div>
