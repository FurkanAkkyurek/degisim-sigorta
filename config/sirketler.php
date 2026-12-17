<?php

/*
| Çalışılan sigorta şirketleri (ana sayfadaki kayan şerit).
| 'logo' boşsa şirket adı yazıyla gösterilir. Logo eklemek için dosyayı
| public/img/sirketler/ klasörüne koyup 'logo' => 'sirketler/dosya.svg' yazın.
| Logolar şirketlerin kendi sitelerindeki simgeden (favicon) alındı; Sompo'nun simgesi
| düşük çözünürlüklü olduğu için harfle gösteriliyor.
| 'renk' logo yokken harf kutusunun rengidir.
| Allianz ve Anadolu Sigorta acenteden teyitli; diğerleri örnek, teyit edilmeli.
*/

return [
    ['ad' => 'Allianz',          'renk' => '#003781', 'logo' => 'sirketler/allianz.png'],
    ['ad' => 'Anadolu Sigorta',  'renk' => '#0060a9', 'logo' => 'sirketler/anadolusigorta.png'],
    ['ad' => 'AXA Sigorta',      'renk' => '#00008f', 'logo' => 'sirketler/axa.png'],
    ['ad' => 'HDI Sigorta',      'renk' => '#006b3f', 'logo' => 'sirketler/hdisigorta.png'],
    ['ad' => 'Sompo Sigorta',    'renk' => '#c8102e', 'logo' => null],
    ['ad' => 'Türkiye Sigorta',  'renk' => '#e30613', 'logo' => 'sirketler/turkiyesigorta.png'],
    ['ad' => 'MAPFRE Sigorta',   'renk' => '#d81e05', 'logo' => 'sirketler/mapfre.png'],
    ['ad' => 'Ray Sigorta',      'renk' => '#e2001a', 'logo' => 'sirketler/raysigorta.png'],
    ['ad' => 'Quick Sigorta',    'renk' => '#00a0df', 'logo' => 'sirketler/quicksigorta.png'],
    ['ad' => 'Neova Sigorta',    'renk' => '#5b2d8e', 'logo' => 'sirketler/neova.png'],
    ['ad' => 'Bereket Sigorta',  'renk' => '#00843d', 'logo' => 'sirketler/bereketsigorta.png'],
    ['ad' => 'Unico Sigorta',    'renk' => '#0050a0', 'logo' => 'sirketler/unicosigorta.png'],
];
