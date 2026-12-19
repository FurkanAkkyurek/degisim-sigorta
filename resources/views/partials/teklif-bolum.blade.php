{{-- Teklif bölümü: solda neden/iletişim, sağda kompakt form --}}
<section class="cta" id="teklif-bolum">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap cta-ic">
        <div class="cta-sol">
            <p class="ust-baslik ust-baslik-acik" data-belir>Ücretsiz teklif</p>
            <h2 class="buyuk" data-kelime>{{ config('firma.soz2') }}</h2>
            <div class="cta-kartlar" data-belir>
                <div class="cta-k"><span>@include('partials.ikon', ['ad' => 'shield'])</span><div><b>Ücretsiz, bağlayıcı değil</b><small>Teklif almak hiçbir yükümlülük getirmez</small></div></div>
                <div class="cta-k"><span>@include('partials.ikon', ['ad' => 'car'])</span><div><b>Birden çok şirket</b><small>Fiyat, teminat ve taksit yan yana</small></div></div>
                <div class="cta-k cta-k-foto"><span>@include('partials.ikon', ['ad' => 'kamera'])</span><div><b>Fotoğrafla teklif</b><small>Ruhsat ya da poliçe resminizi forma ekleyin, gerisini biz yapalım</small></div></div>
                <div class="cta-k"><span>@include('partials.ikon', ['ad' => 'heart'])</span><div><b>Aynı gün dönüş</b><small>Çalışma saatleri içinde sizi ararız</small></div></div>
            </div>
            <div class="cta-hizli" data-belir>
                <span>Form doldurmak istemiyor musunuz?</span>
                <a href="tel:{{ config('firma.telefon_link') }}" class="dugme dugme-cizgi dugme-kucuk">Ara · {{ config('firma.telefon') }}</a>
                @if (config('firma.whatsapp'))<a href="https://wa.me/{{ config('firma.whatsapp') }}" target="_blank" rel="noopener" class="dugme dugme-wa dugme-kucuk">@include('partials.wa-ikon') WhatsApp</a>@endif
            </div>
        </div>
        <div class="cta-sag" data-belir>
            @include('partials.teklif-formu', ['branslar' => $branslar])
        </div>
    </div>
</section>
