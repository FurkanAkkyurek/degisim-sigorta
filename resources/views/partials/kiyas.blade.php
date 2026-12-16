{{-- Teklif karşılaştırma animasyonu (örnek görünüm) --}}
<div class="kiyas" data-kiyas aria-hidden="true">
    <div class="kiyas-telefon">
        <div class="kt-bas"><span class="kt-avatar">@include('partials.logo-isaret')</span><div><b>Değişim Sigorta</b><small>çevrimiçi</small></div></div>
        <div class="kt-balon kt-giden"><span class="kt-foto">@include('partials.ikon', ['ad' => 'car'])</span>Ruhsat fotoğrafı<i>✓✓</i></div>
        <div class="kt-balon kt-gelen">Teklifleriniz hazırlanıyor…</div>
    </div>
    <div class="kiyas-pano">
        <div class="kp-ust"><span data-kiyas-brans>Kasko</span> teklifleri <em>örnek görünüm</em></div>
        <ul class="kp-liste" data-kiyas-liste>
            @foreach (['A', 'B', 'C', 'D'] as $h)
                <li data-kiyas-satir><span class="kp-logo">{{ $h }}</span><span class="kp-ad">Sigorta şirketi {{ $h }}</span><span class="kp-cubuk"><i></i></span><span class="kp-rozet">En uygun</span></li>
            @endforeach
        </ul>
        <div class="kp-alt"><span class="kp-kalkan">@include('partials.ikon', ['ad' => 'shield'])</span>Aynı teminat, yan yana fiyat</div>
    </div>
</div>
