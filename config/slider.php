<?php

/*
| Ana sayfa giriş slider'ı. "gorsel": config/gorseller.php anahtarı.
| "one": bu slaytta öne çıkan uçuşan sigorta türleri (config/branslar.php anahtarları).
*/

return [
    [
        'gorsel' => 'kasko',
        'ust'    => 'Kasko · Trafik',
        'baslik' => 'Yolda yalnız değilsiniz.',
        'alt'    => 'Trafik sigortası ve kaskoda birden çok şirketin teklifini yan yana koyuyor, aracınıza en uygun poliçeyi aynı görüşmede çıkarıyoruz.',
        'link'   => 'kasko',
        'one'    => ['kasko', 'trafik'],
    ],
    [
        'gorsel' => 'aile-ev',
        'ust'    => 'Konut · DASK',
        'baslik' => 'Eviniz, en değerli yatırımınız.',
        'alt'    => 'Zorunlu deprem sigortasından yangın, su baskını ve hırsızlık güvencesine kadar evinizin konumuna ve katına özel çözümler.',
        'link'   => 'konut',
        'one'    => ['konut', 'dask'],
    ],
    [
        'gorsel' => 'aile-araba',
        'ust'    => 'Sağlık · Hayat',
        'baslik' => 'Sevdikleriniz hep güvende.',
        'alt'    => 'Özel ve tamamlayıcı sağlık sigortası, hayat ve ferdi kaza poliçeleriyle ailenizin yarınını bugünden koruyun.',
        'link'   => 'saglik',
        'one'    => ['saglik', 'hayat'],
    ],
    [
        'gorsel' => 'nakliyat',
        'ust'    => 'İşyeri · İnşaat · Nakliyat',
        'baslik' => 'İşiniz durmasın.',
        'alt'    => 'Dükkânınızdan şantiyenize, yurt içi ve yurt dışı sevkiyatlarınıza kadar işletmenizi tek acenteden sigortalayın.',
        'link'   => 'isyeri',
        'one'    => ['isyeri', 'insaat', 'nakliyat'],
    ],
];
