@extends('layouts.app')

@section('baslik', 'Değişim Sigorta | Karaman Sigorta Acentesi — Trafik, Kasko, DASK, Sağlık')
@section('govde', 'sayfa-ana')

@section('icerik')
{{-- ============ GİRİŞ ============ --}}
<section class="giris">
    <div class="giris-zemin" aria-hidden="true">
        <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none"></svg>
        <canvas class="giris-noktalar" data-alan-noktalar></canvas>
    </div>

    <div class="kap giris-ic">
        <div class="giris-metin">
            <p class="rozet" data-giris="1"><span class="nokta"></span> Karaman · Sigorta aracılık hizmetleri</p>
            <h1 class="dev" data-kelime>Poliçenizi bir kez kuralım. <em>Gerisini biz takip edelim.</em></h1>
            <p class="giris-alt" data-giris="3">Trafik, kasko, DASK, konut, sağlık ve işyeri sigortasında birden çok şirketin teklifini yan yana koyuyor, size uygun olanı aynı görüşmede çıkarıyoruz.</p>
            <div class="giris-dugmeler" data-giris="4">
                <a href="{{ route('iletisim') }}#teklif" class="dugme dugme-beyaz">Ücretsiz teklif al <span class="ok">→</span></a>
                <a href="tel:{{ config('firma.telefon_link') }}" class="dugme dugme-cizgi">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
                    {{ config('firma.telefon') }}
                </a>
            </div>
        </div>

        {{-- Eğilerek yerine oturan panel --}}
        <div class="panel-sahne" data-panel-sahne>
            <div class="panel" data-panel>
                <div class="panel-ust">
                    <div class="panel-sol">
                        <span class="panel-etiket">Poliçe panelim</span>
                        <div class="panel-dev"><span data-sayac="12">0</span><small>gün</small></div>
                        <span class="panel-chip"><i></i> Kasko yenilemesine kalan süre · biz hatırlatırız</span>
                    </div>
                    <div class="panel-sekme" role="presentation"><span>Kasko</span><span class="secili">Trafik</span><span>DASK</span></div>
                </div>

                <div class="panel-govde">
                    <ul class="panel-liste">
                        <li><span>Kasko</span><b class="durum durum-sari">Yenileme</b></li>
                        <li><span>Trafik</span><b class="durum">Aktif</b></li>
                        <li><span>DASK</span><b class="durum">Aktif</b></li>
                        <li><span>Konut</span><b class="durum durum-mavi">Teklif hazır</b></li>
                    </ul>

                    <div class="panel-grafik">
                        <div class="grafik-baslik"><span>Örnek teklif karşılaştırması</span><span class="ufak-mono">5 şirket</span></div>
                        <svg viewBox="0 0 400 170" class="grafik" data-grafik>
                            <defs>
                                <linearGradient id="gAlan" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#8fb3ff" stop-opacity=".45"/><stop offset="1" stop-color="#8fb3ff" stop-opacity="0"/></linearGradient>
                            </defs>
                            <g class="grafik-cizgiler">
                                <line x1="0" x2="400" y1="30" y2="30"/><line x1="0" x2="400" y1="75" y2="75"/><line x1="0" x2="400" y1="120" y2="120"/>
                            </g>
                            <path class="grafik-alan" d="M0 120 C40 110 60 96 90 98 S150 70 190 84 S250 40 290 52 S350 22 400 18 L400 170 L0 170Z" fill="url(#gAlan)"/>
                            <path class="grafik-yol" d="M0 120 C40 110 60 96 90 98 S150 70 190 84 S250 40 290 52 S350 22 400 18" fill="none"/>
                            <g class="grafik-cubuklar">
                                <rect x="30" y="112" width="26" height="58" rx="5"/>
                                <rect x="105" y="96" width="26" height="74" rx="5"/>
                                <rect x="180" y="132" width="26" height="38" rx="5" class="en-iyi"/>
                                <rect x="255" y="88" width="26" height="82" rx="5"/>
                                <rect x="330" y="104" width="26" height="66" rx="5"/>
                            </g>
                            <circle class="grafik-nokta" cx="193" cy="84" r="5"/>
                        </svg>
                        <div class="grafik-ipucu"><b>En uygun teklif</b><span>aynı teminat, en düşük prim</span></div>
                        <div class="grafik-eksen"><span>A</span><span>B</span><span>C</span><span>D</span><span>E</span></div>
                    </div>
                </div>

                <div class="panel-alt">
                    <span><i class="l1"></i>Zorunlu 2</span>
                    <span><i class="l2"></i>İsteğe bağlı 2</span>
                    <span><i class="l3"></i>Teklif bekleyen 1</span>
                    <span class="panel-not">Örnek görünüm</span>
                </div>
            </div>
        </div>
    </div>

    <div class="serit" aria-hidden="true">
        <div class="serit-ic">
            @for ($t = 0; $t < 2; $t++)
                @foreach ($branslar as $x)<span>{{ $x['ad'] }}</span><i>✦</i>@endforeach
            @endfor
        </div>
    </div>
</section>

{{-- ============ BRANŞLAR ============ --}}
<section class="bolum">
    <div class="kap">
        <div class="bolum-bas">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Neleri sigortalıyoruz</p>
            <h2 class="buyuk" data-kelime>Aracınızdan evinize, işyerinizden yükünüze. Tek acente, dokuz branş.</h2>
            <p class="bolum-aciklama" data-belir>Zorunlu poliçelerden isteğe bağlı güvencelere kadar tüm sigorta işlemlerinizi tek yerden yürütüyoruz. Her branş için birden çok şirketten teklif alıp karşılaştırıyoruz.</p>
        </div>

        <div class="kartlar">
            @foreach ($branslar as $s => $x)
                @include('partials.brans-kart', ['s' => $s, 'x' => $x, 'i' => $loop->iteration])
            @endforeach
        </div>
    </div>
</section>

{{-- ============ NEDEN ============ --}}
<section class="bolum bolum-gri">
    <div class="kap">
        <div class="ikili-bas">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Nasıl çalışıyoruz</p>
            <h2 class="buyuk" data-kelime>Bir kez anlatın. Yenilemeyi, hasarı ve evrakı biz takip edelim.</h2>
        </div>

        <div class="ozellikler">
            <article class="ozellik" data-belir>
                <h3>Karşılaştırmalı teklif</h3>
                <p>Tek şirkete bağlı kalmıyoruz. Aynı teminatlar için farklı şirketlerin fiyatlarını yan yana koyup farkı size açıkça gösteriyoruz.</p>
                <div class="mini-cubuk" aria-hidden="true"><i style="--h:.62"></i><i style="--h:.8"></i><i style="--h:.38" class="en-iyi"></i><i style="--h:.9"></i><i style="--h:.7"></i></div>
            </article>
            <article class="ozellik" data-belir>
                <h3>Yenileme takibi</h3>
                <p>Poliçenizin bitiş tarihini biz izleriz. Süre dolmadan arar, yeni teklifleri hazırlarız; trafik ve DASK'ınız boşta kalmaz.</p>
                <div class="mini-takvim" aria-hidden="true">
                    @for ($g = 1; $g <= 21; $g++)<i class="{{ $g === 16 ? 'isaretli' : '' }}"></i>@endfor
                </div>
            </article>
            <article class="ozellik ozellik-mavi" data-belir>
                <h3>Hasar anında yanınızda</h3>
                <p>Kaza ya da hasar olduğunda tutanaktan eksper sürecine kadar ne yapmanız gerektiğini adım adım söyleriz.</p>
                <a href="tel:{{ config('firma.telefon_link') }}" class="ozellik-dev" data-rulo="{{ config('firma.telefon') }}">{{ config('firma.telefon') }}</a>
            </article>
        </div>
    </div>
</section>

{{-- ============ ADIMLAR ============ --}}
<section class="bolum">
    <div class="kap adimlar-kap">
        <div class="adimlar-sol">
            <p class="rozet rozet-acik" data-belir><span class="nokta"></span> Teklif süreci</p>
            <h2 class="buyuk" data-kelime>Üç adımda poliçe.</h2>
            <p class="bolum-aciklama" data-belir>Evrak toplamakla uğraşmayın. Çoğu poliçe için birkaç bilgi yeterli; gerisini sistemden biz sorguluyoruz.</p>
            <a href="{{ route('iletisim') }}#teklif" class="dugme" data-belir>Teklif iste <span class="ok">→</span></a>
        </div>
        <ol class="adimlar">
            <li data-belir>
                <span class="adim-no" data-rulo="01">01</span>
                <div><h3>Bilgilerinizi iletin</h3><p>Telefonla, formla ya da ofisimize uğrayarak. Araç için ruhsat, konut için adres yeterli.</p></div>
            </li>
            <li data-belir>
                <span class="adim-no" data-rulo="02">02</span>
                <div><h3>Teklifleri karşılaştıralım</h3><p>Farklı şirketlerin fiyat ve teminatlarını birlikte inceler, ihtiyacınıza uygun olanı seçeriz.</p></div>
            </li>
            <li data-belir>
                <span class="adim-no" data-rulo="03">03</span>
                <div><h3>Poliçeniz hazır</h3><p>Poliçenizi düzenler, size iletiriz. Yenileme zamanı geldiğinde biz sizi ararız.</p></div>
            </li>
        </ol>
    </div>
</section>

{{-- ============ FOTOĞRAF ŞERİDİ ============ --}}
<section class="foto-serit" aria-label="Branşlar">
    <div class="foto-iz" data-foto-iz>
        @foreach (['kasko', 'konut', 'saglik', 'isyeri', 'insaat', 'nakliyat'] as $k)
            <a href="{{ route('brans', $k) }}" class="foto">
                <img src="{{ gorsel($k, 1000) }}" alt="{{ $branslar[$k]['ad'] }}" loading="lazy" data-paralaks>
                <span>{{ $branslar[$k]['ad'] }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- ============ TEKLİF ============ --}}
<section class="cta">
    <svg class="ipek" data-ipek viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="kap cta-ic">
        <div class="cta-sol">
            <p class="rozet" data-belir><span class="nokta"></span> Bize ulaşın</p>
            <h2 class="buyuk" data-kelime>Teklifiniz bir telefon uzaklıkta.</h2>
            <p class="giris-alt" data-belir>Formu doldurun, çalışma saatleri içinde sizi arayalım. Ya da doğrudan ofisimize gelin.</p>
            <ul class="cta-bilgi" data-belir>
                <li><small>Telefon</small><a href="tel:{{ config('firma.telefon_link') }}">{{ config('firma.telefon') }}</a></li>
                <li><small>Adres</small><span>{{ config('firma.adres') }}, Karaman</span></li>
                <li><small>Hafta içi</small><span>{{ config('firma.saatler.0.1') }}</span></li>
            </ul>
        </div>
        <div class="cta-sag" data-belir>
            @include('partials.teklif-formu', ['branslar' => $branslar])
        </div>
    </div>
</section>
@endsection
