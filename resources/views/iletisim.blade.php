@extends('layouts.app')
@section('baslik', 'İletişim ve Teklif | Değişim Sigorta Karaman')
@section('aciklama', 'Değişim Sigorta Karaman iletişim: 444 88 49 · '.config('firma.adres').', Karaman. Ücretsiz sigorta teklifi alın.')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'İletişim', 'alt' => 'Teklif almak, poliçenizi yenilemek ya da hasar bildirmek için bize ulaşın.'])

<section class="bolum">
    <div class="kap iletisim-kap">
        <div>
            <div class="iletisim-kartlar">
                <a class="i-kart i-kart-mavi" href="tel:{{ config('firma.telefon_link') }}" data-belir><small>Telefon</small><b data-rulo="{{ config('firma.telefon') }}">{{ config('firma.telefon') }}</b><span>Aramak için dokunun</span></a>
                @if (config('firma.whatsapp'))
                    <a class="i-kart" href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" data-belir><small>WhatsApp</small><b>Mesaj gönderin</b><span>Ruhsat ya da poliçe fotoğrafını iletebilirsiniz</span></a>
                @endif
                <div class="i-kart" data-belir><small>Adres</small><b>{{ config('firma.adres') }}</b><span>{{ config('firma.ilce_il') }}</span></div>
                <div class="i-kart" data-belir><small>Çalışma saatleri</small>
                    @foreach (config('firma.saatler') as [$gun, $saat])<p class="saat"><span>{{ $gun }}</span><span>{{ $saat }}</span></p>@endforeach
                </div>
                <a class="i-kart" href="https://www.instagram.com/{{ config('firma.instagram') }}/" target="_blank" rel="noopener" data-belir><small>Instagram</small><b>{{ '@'.config('firma.instagram') }}</b><span>Güncel duyurular</span></a>
                @if (config('firma.eposta'))
                    <a class="i-kart" href="mailto:{{ config('firma.eposta') }}" data-belir><small>E-posta</small><b>{{ config('firma.eposta') }}</b><span>Evrak gönderimi için</span></a>
                @endif
            </div>
            @include('partials.harita')
        </div>
        <div class="yapiskan">
            @include('partials.teklif-formu', ['branslar' => $branslar])
        </div>
    </div>
</section>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
@endpush
