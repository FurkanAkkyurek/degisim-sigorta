<?php

/*
|--------------------------------------------------------------------------
| Sigorta branşları
|--------------------------------------------------------------------------
| Her branş /sigortalar/{slug} adresinde kendi sayfasını alır.
| "ikon": noktalı (halftone) kart çizimi — car, shield, quake, house, heart,
|         family, shop, crane, truck
| "gorsel": config/gorseller.php içindeki anahtar
*/

return [
    'trafik' => [
        'ad'     => 'Trafik Sigortası',
        'kisa'   => 'Zorunlu mali sorumluluk. Karşı tarafa verilen zararı karşılar.',
        'etiket' => 'Zorunlu',
        'ikon'   => 'shield',
        'gorsel' => 'trafik',
        'aciklama' => "Karayollarında trafiğe çıkan her motorlu araç için yaptırılması zorunlu olan sigortadır. Kazada karşı tarafa verdiğiniz maddi ve bedeni zararları, poliçedeki limitler dahilinde karşılar. Kendi aracınızdaki hasarı karşılamaz; bunun için kasko gerekir.\n\nRuhsat bilgilerinizle birkaç şirketin teklifini karşılaştırıp size en uygun olanı aynı görüşmede çıkarıyoruz.",
        'kapsam' => [
            'Karşı araçta ve eşyada oluşan maddi zararlar',
            'Kazada yaralanma, sakatlık ve vefat teminatları',
            'Tedavi giderleri',
            'Hasarsızlık indirimi takibi',
        ],
        'gerekenler' => ['Ruhsat (seri no)', 'Araç sahibinin T.C. kimlik no / vergi no', 'Varsa önceki poliçe bilgisi'],
    ],
    'kasko' => [
        'ad'     => 'Kasko',
        'kisa'   => 'Kendi aracınızı kaza, hırsızlık, yangın ve doğal afetlere karşı korur.',
        'etiket' => 'Araç',
        'ikon'   => 'car',
        'gorsel' => 'kasko',
        'aciklama' => "Kasko, trafik sigortasının karşılamadığı kendi araç hasarınızı güvence altına alır. Çarpma, çarpılma, hırsızlık, yangın, sel ve dolu gibi riskler poliçenizin kapsamına göre karşılanır.\n\nİkame araç, cam, mini onarım ve yol yardımı gibi ek teminatları ihtiyacınıza göre seçer, farklı şirketlerin fiyatlarını yan yana koyarız.",
        'kapsam' => [
            'Çarpma, çarpışma ve devrilme',
            'Hırsızlık ve hırsızlık girişimi',
            'Yangın, sel, dolu ve deprem (seçime bağlı)',
            'Cam kırılması ve mini onarım',
            'İkame araç ve 7/24 yol yardımı (seçime bağlı)',
        ],
        'gerekenler' => ['Ruhsat (seri no)', 'T.C. kimlik no / vergi no', 'Varsa aksesuar ve ek donanım listesi'],
    ],
    'dask' => [
        'ad'     => 'DASK',
        'kisa'   => 'Zorunlu deprem sigortası. Konutunuzu depreme karşı güvenceye alır.',
        'etiket' => 'Zorunlu',
        'ikon'   => 'quake',
        'gorsel' => 'dask',
        'aciklama' => "Zorunlu Deprem Sigortası (DASK), tapuya kayıtlı meskenlerin deprem ve depremin yol açtığı yangın, patlama, tsunami ve yer kaymasıyla oluşan zararlarını, poliçedeki teminat limitine kadar karşılar. Elektrik, su ve doğalgaz aboneliği ile tapu işlemlerinde poliçe istenir.\n\nAdres kodunuzla poliçenizi düzenler, yenileme tarihini sizin yerinize takip ederiz.",
        'kapsam' => [
            'Deprem ve deprem kaynaklı yangın',
            'Deprem kaynaklı patlama, tsunami ve yer kayması',
            'Binanın temel, ana duvar, çatı ve merdivenleri',
        ],
        'gerekenler' => ['Tapu bilgileri', 'UAVT adres kodu (biz de bulabiliriz)', 'Konutun brüt metrekaresi ve yapı tarzı'],
    ],
    'konut' => [
        'ad'     => 'Konut Sigortası',
        'kisa'   => 'Eviniz ve eşyalarınız için yangın, su baskını ve hırsızlık güvencesi.',
        'etiket' => 'Ev',
        'ikon'   => 'house',
        'gorsel' => 'konut',
        'aciklama' => "DASK yalnızca binayı ve yalnızca depremi kapsar. Konut sigortası ise yangın, su baskını, hırsızlık, cam kırılması ve fırtına gibi gündelik riskleri hem bina hem eşya için güvenceye alır.\n\nKiracıysanız yalnızca eşyanızı, ev sahibiyseniz binayı ve eşyayı birlikte sigortalayabilirsiniz.",
        'kapsam' => [
            'Yangın, yıldırım ve infilak',
            'Dahili su ve sel baskını',
            'Hırsızlık ve cam kırılması',
            'Fırtına, kar ağırlığı, dolu',
            'Acil çilingir, tesisatçı ve elektrikçi hizmetleri',
        ],
        'gerekenler' => ['Konut adresi', 'Bina ve eşya için yaklaşık bedel', 'Varsa DASK poliçe numarası'],
    ],
    'saglik' => [
        'ad'     => 'Sağlık Sigortası',
        'kisa'   => 'Özel ve tamamlayıcı sağlık sigortası ile anlaşmalı hastanelerde tedavi.',
        'etiket' => 'Kişi',
        'ikon'   => 'heart',
        'gorsel' => 'saglik',
        'aciklama' => "Özel sağlık sigortası, anlaşmalı özel hastanelerde yatarak ve ayakta tedavi giderlerinizi poliçe kapsamında karşılar. Tamamlayıcı sağlık sigortası ise SGK'lı olanlar için anlaşmalı hastanelerde fark ücretini büyük ölçüde ortadan kaldırır.\n\nYaşınıza, ailenize ve tercih ettiğiniz hastanelere göre uygun planı birlikte seçeriz.",
        'kapsam' => [
            'Yatarak tedavi ve ameliyat giderleri',
            'Ayakta tedavi, tahlil ve görüntüleme (plana göre)',
            'Tamamlayıcı sağlıkta SGK fark ücretleri',
            'Doğum ve check-up (plana göre)',
        ],
        'gerekenler' => ['T.C. kimlik no', 'Doğum tarihi', 'Sigortalanacak aile bireyleri'],
    ],
    'hayat' => [
        'ad'     => 'Hayat ve Ferdi Kaza',
        'kisa'   => 'Siz ve aileniz için beklenmedik durumlara karşı maddi güvence.',
        'etiket' => 'Kişi',
        'ikon'   => 'family',
        'gorsel' => 'hayat',
        'aciklama' => "Hayat sigortası vefat ve maluliyet gibi durumlarda sevdiklerinize belirlediğiniz teminatı ödeyerek ailenizin bütçesini korur. Ferdi kaza sigortası ise kaza sonucu oluşan vefat, sürekli sakatlık ve tedavi giderlerine karşı güvence sağlar.\n\nKredi kullanırken istenen hayat sigortası için de karşılaştırmalı teklif hazırlarız.",
        'kapsam' => [
            'Vefat teminatı',
            'Kaza sonucu sürekli sakatlık',
            'Kaza kaynaklı tedavi giderleri',
            'Kredi bağlantılı hayat poliçeleri',
        ],
        'gerekenler' => ['T.C. kimlik no', 'Doğum tarihi', 'İstenen teminat tutarı'],
    ],
    'isyeri' => [
        'ad'     => 'İşyeri Sigortası',
        'kisa'   => 'Dükkân, ofis ve depolarınız için yangın, hırsızlık ve sorumluluk güvencesi.',
        'etiket' => 'İşletme',
        'ikon'   => 'shop',
        'gorsel' => 'isyeri',
        'aciklama' => "İşyeri sigortası; binanızı, demirbaşlarınızı, makinelerinizi ve stoklarınızı yangın, su baskını, hırsızlık ve doğal afetlere karşı korur. İsteğe bağlı olarak üçüncü şahıslara karşı sorumluluk ve iş durması gibi teminatlar eklenebilir.\n\nİşinizin türüne göre gerçekçi bedeller belirleyip eksik sigortadan kaçınmanıza yardımcı oluruz.",
        'kapsam' => [
            'Bina, demirbaş, makine ve emtia',
            'Yangın, deprem ve su baskını',
            'Hırsızlık ve cam kırılması',
            'Üçüncü şahıs mali sorumluluk',
            'İş durması / kâr kaybı (seçime bağlı)',
        ],
        'gerekenler' => ['İşyeri adresi ve faaliyet konusu', 'Bina, demirbaş ve stok için yaklaşık bedeller', 'Vergi no'],
    ],
    'insaat' => [
        'ad'     => 'İnşaat Sigortası',
        'kisa'   => 'Şantiyeden teslime kadar inşaat işlerini tüm risklere karşı korur.',
        'etiket' => 'Proje',
        'ikon'   => 'crane',
        'gorsel' => 'insaat',
        'aciklama' => "İnşaat all risks sigortası, yapım süresince şantiyede oluşabilecek ani ve beklenmedik maddi zararları kapsar: yangın, sel, deprem, hırsızlık ve işçilik hatası kaynaklı hasarlar gibi. Üçüncü şahıslara verilen zararlar da ek teminatla eklenebilir.\n\nProje bedeli ve süresine göre teklifinizi hazırlar, iş makineleri için de ayrı poliçe çıkarırız.",
        'kapsam' => [
            'Yapı ve geçici işler',
            'Şantiyedeki malzeme ve ekipman',
            'Yangın, sel, deprem ve hırsızlık',
            'Üçüncü şahıs mali sorumluluk',
            'İş makineleri (ayrı poliçe)',
        ],
        'gerekenler' => ['Proje adı ve adresi', 'Sözleşme bedeli ve inşaat süresi', 'Yüklenici bilgileri'],
    ],
    'nakliyat' => [
        'ad'     => 'Nakliyat Sigortası',
        'kisa'   => 'Yurt içi ve yurt dışı taşınan yükünüz yolda güvende.',
        'etiket' => 'Yük',
        'ikon'   => 'truck',
        'gorsel' => 'nakliyat',
        'aciklama' => "Nakliyat sigortası; karayolu, denizyolu, havayolu ve demiryoluyla taşınan emtianızı yükleme noktasından varış noktasına kadar kaza, çalınma, kırılma ve ıslanma gibi risklere karşı korur.\n\nTek sefer ya da yıllık abonman poliçe seçenekleriyle yurt içi ve yurt dışı tüm sevkiyatlarınız için teklif hazırlarız.",
        'kapsam' => [
            'Kaza, devrilme ve çarpışma',
            'Hırsızlık ve kayıp',
            'Kırılma, ıslanma ve yükleme-boşaltma hasarları',
            'Tek sefer veya yıllık abonman',
        ],
        'gerekenler' => ['Yükün cinsi ve bedeli', 'Çıkış ve varış noktası', 'Taşıma şekli ve tarihi'],
    ],
];
