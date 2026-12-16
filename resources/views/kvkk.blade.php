@extends('layouts.app')
@section('baslik', 'KVKK Aydınlatma Metni | Değişim Sigorta')

@section('icerik')
@include('partials.sayfa-bas', ['baslik' => 'KVKK Aydınlatma Metni'])
<section class="bolum">
    <div class="kap yazi yazi-dar">
        <p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında {{ config('firma.unvan') }} ("Acente") tarafından, web sitesindeki teklif formu aracılığıyla paylaştığınız kişisel verilerin işlenmesine ilişkin olarak hazırlanmıştır.</p>
        <h3>İşlenen veriler</h3>
        <p>Ad soyad, telefon numarası, talep ettiğiniz sigorta türü ve not alanına yazdığınız bilgiler.</p>
        <h3>Amaç ve hukuki sebep</h3>
        <p>Verileriniz, talebiniz üzerine sizinle iletişime geçmek ve sigorta teklifi hazırlamak amacıyla, bir sözleşmenin kurulmasına doğrudan ilişkin olması hukuki sebebine dayanarak işlenir.</p>
        <h3>Aktarım</h3>
        <p>Teklif hazırlanabilmesi için verileriniz yalnızca gerekli olduğu ölçüde, çalışılan sigorta şirketlerine aktarılabilir.</p>
        <h3>Haklarınız</h3>
        <p>KVKK'nın 11. maddesi kapsamındaki haklarınızı kullanmak için {{ config('firma.adres') }}, {{ config('firma.ilce_il') }} adresine yazılı olarak ya da {{ config('firma.telefon') }} numarasından bize ulaşabilirsiniz.</p>
        <p class="kucuk-not">Bu metin genel bir taslaktır; yayına almadan önce acentenin hukuk danışmanına kontrol ettirilmesi önerilir.</p>
    </div>
</section>
@endsection
