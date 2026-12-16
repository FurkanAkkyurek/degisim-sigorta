@php($secili = old('brans', $secili ?? 'kasko'))
<form class="teklif-form" method="POST" action="{{ route('teklif') }}" id="teklif" novalidate>
    @csrf
    @if (session('teklif_ok'))
        <div class="form-ok" role="status">
            <b>Talebiniz bize ulaştı.</b>
            <span>Çalışma saatleri içinde sizi arayıp teklifinizi ileteceğiz. Acele ederseniz {{ config('firma.telefon') }}.</span>
        </div>
    @endif

    <div class="form-baslik">
        <span class="ufak">Ücretsiz teklif</span>
        <h3>Size en uygun poliçeyi bulalım.</h3>
    </div>

    <fieldset class="brans-sec">
        <legend class="sr">Sigorta türü</legend>
        @foreach ($branslar as $s => $x)
            <label><input type="radio" name="brans" value="{{ $s }}" @checked($secili === $s)><span>{{ $x['ad'] }}</span></label>
        @endforeach
    </fieldset>

    <div class="alanlar">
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
        <input type="text" name="web_adresi" class="tuzak" tabindex="-1" autocomplete="off" aria-hidden="true">
    </div>

    <label class="onay">
        <input type="checkbox" name="kvkk" value="1" @checked(old('kvkk')) required>
        <span><a href="{{ route('kvkk') }}" target="_blank">Aydınlatma metnini</a> okudum; teklif için benimle iletişime geçilmesini kabul ediyorum.</span>
    </label>
    @error('kvkk')<em class="hata">{{ $message }}</em>@enderror

    <button class="dugme dugme-tam" type="submit">Teklif iste <span class="ok">→</span></button>
</form>
