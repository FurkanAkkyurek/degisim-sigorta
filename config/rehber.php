<?php

// Sigortalar sayfası "Size hangi sigorta lazım?" rehberi
return [
    'durumlar' => [
        'arac'    => ['ad' => 'Aracım var',        'ikon' => 'car',    'oner' => ['trafik' => 'Araç sahipleri için zorunlu', 'kasko' => 'Kendi aracınızın hasarı için']],
        'evsahibi'=> ['ad' => 'Ev sahibiyim',      'ikon' => 'house',  'oner' => ['dask' => 'Tapulu konutlar için zorunlu', 'konut' => 'Yangın, su, hırsızlık için']],
        'kiraci'  => ['ad' => 'Kiracıyım',         'ikon' => 'house',  'oner' => ['konut' => 'Eşyalarınızı güvenceye alır']],
        'aile'    => ['ad' => 'Ailemi korumak istiyorum', 'ikon' => 'family', 'oner' => ['saglik' => 'Özel hastanede tedavi için', 'hayat' => 'Beklenmedik durumlara karşı']],
        'isyeri'  => ['ad' => 'İşyerim var',       'ikon' => 'shop',   'oner' => ['isyeri' => 'Demirbaş, stok ve sorumluluk için']],
        'insaat'  => ['ad' => 'İnşaat yapıyorum',  'ikon' => 'crane',  'oner' => ['insaat' => 'Şantiye riskleri için']],
        'yuk'     => ['ad' => 'Yük taşıyorum',     'ikon' => 'truck',  'oner' => ['nakliyat' => 'Yolda yükünüz için']],
    ],
    'zorunlu' => ['trafik', 'dask'],
    'korur' => [
        'trafik'   => 'Karşı tarafa verdiğiniz zararı',
        'kasko'    => 'Kendi aracınızı',
        'dask'     => 'Konutun binasını depreme karşı',
        'konut'    => 'Bina ve eşyayı yangın, su, hırsızlığa karşı',
        'saglik'   => 'Özel hastane tedavi giderlerini',
        'hayat'    => 'Sevdiklerinizin geleceğini',
        'isyeri'   => 'Demirbaş, stok ve üçüncü kişileri',
        'insaat'   => 'Şantiyeyi ve yapım işlerini',
        'nakliyat' => 'Taşınan yükü',
    ],
];
