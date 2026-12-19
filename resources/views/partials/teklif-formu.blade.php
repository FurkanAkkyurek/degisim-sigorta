@php($secili = old('brans', $secili ?? request('brans', 'kasko')))
<form class="teklif-form" method="POST" action="{{ route('teklif') }}" id="teklif" enctype="multipart/form-data" data-teklif-form novalidate>
    @csrf
    @if (session('teklif_ok'))
        <div class="form-ok" role="status">
            <b>Talebiniz bize ulaştı.</b>
            <span>Çalışma saatleri içinde sizi arayıp teklifinizi ileteceğiz. Acele ederseniz {{ config('firma.telefon') }}.</span>
        </div>
    @endif

    <div class="form-baslik">
        <span class="ufak">Ücretsiz teklif · 2 dakika</span>
        <h3>Size en uygun poliçeyi bulalım.</h3>
    </div>

    {{-- Masaüstü: seçim düğmeleri (formu göndermez, listeyi günceller) --}}
    <div class="brans-sec" role="group" aria-label="Sigorta türü" data-brans-dugmeler>
        @foreach ($branslar as $s => $x)
            <button type="button" data-brans-sec="{{ $s }}" class="{{ $secili === $s ? 'secili' : '' }}" aria-pressed="{{ $secili === $s ? 'true' : 'false' }}">{{ $x['ad'] }}</button>
        @endforeach
    </div>

    <div class="alanlar">
        {{-- Mobil: açılır liste (her ekranda gönderilen alan budur) --}}
        <label class="alan alan-genis alan-sec">
            <span>Sigorta türü</span>
            <select name="brans" data-brans-liste>
                @foreach ($branslar as $s => $x)
                    <option value="{{ $s }}" @selected($secili === $s)>{{ $x['ad'] }}</option>
                @endforeach
            </select>
        </label>
        <label class="alan">
            <span>Ad soyad</span>
            <input type="text" name="ad" value="{{ old('ad') }}" autocomplete="name" required maxlength="80">
            @error('ad')<em>{{ $message }}</em>@enderror
        </label>
        <label class="alan">
            <span>Telefon</span>
            <input type="tel" name="telefon" value="{{ old('telefon') }}" autocomplete="tel" inputmode="tel" placeholder="05xx xxx xx xx" required maxlength="20">
            @error('telefon')<em>{{ $message }}</em>@enderror
        </label>
        <label class="alan alan-genis">
            <span>Not <small>(isteğe bağlı — plaka, adres, metrekare…)</small></span>
            <textarea name="not" rows="2" maxlength="600">{{ old('not') }}</textarea>
        </label>
        <div class="alan alan-genis alan-foto" data-foto-alan>
            <span>Ruhsat / poliçe fotoğrafı <small>(isteğe bağlı — en fazla 3 dosya)</small></span>
            <label class="foto-kutu" data-foto-kutu>
                <input type="file" name="foto[]" accept="image/*,.pdf" multiple data-foto-input>
                <span class="foto-ikon">@include('partials.ikon', ['ad' => 'kamera'])</span>
                <span class="foto-metin"><b>Ruhsat resminizi atın</b><small>Fotoğraf çekin ya da galeriden seçin · JPG, PNG, PDF · en fazla 8 MB</small></span>
            </label>
            <div class="foto-liste" data-foto-liste></div>
            <em class="foto-uyari" data-foto-uyari hidden></em>
            @error('foto')<em>{{ $message }}</em>@enderror
            @error('foto.*')<em>{{ $message }}</em>@enderror
        </div>
        <div class="alan alan-genis alan-kod" data-kod-alan hidden>
            <span>Kampanya kodunuz</span>
            <input type="text" name="kod" value="{{ old('kod', request('kod')) }}" readonly data-kod-input>
        </div>
        <input type="text" name="web_adresi" class="tuzak" tabindex="-1" autocomplete="off" aria-hidden="true">
    </div>

    <label class="onay">
        <input type="checkbox" name="kvkk" value="1" @checked(old('kvkk')) required>
        <span><a href="{{ route('kvkk') }}" target="_blank">Aydınlatma metnini</a> okudum; teklif için benimle iletişime geçilmesini kabul ediyorum.</span>
    </label>
    @error('kvkk')<em class="hata">{{ $message }}</em>@enderror

    <button class="dugme dugme-tam" type="submit">Teklif iste <span class="ok">→</span></button>
    <p class="form-alt">Ya da hemen arayın: <a href="tel:{{ config('firma.telefon_link') }}">{{ config('firma.telefon') }}</a></p>
</form>
