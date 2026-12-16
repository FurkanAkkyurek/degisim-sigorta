<?php

/*
| Müşteri yorumları — yalnızca gerçek ve izni alınmış yorumlar ekleyin.
| ['ad' => 'Ayşe K.', 'brans' => 'Kasko', 'metin' => '...', 'puan' => 5]
| Liste boşken bölüm yalnızca Google puanını ve Google'daki yorumlara bağlantıyı gösterir.
*/

return [
    'google_puan'  => '4,2',
    'google_sayi'  => 9,
    'google_link'  => 'https://share.google/erQo7SW7yGZpxS6s4',
    // Google İşletme Profili > "Yorum iste" bağlantısı (g.page/r/.../review) buraya yapıştırılmalı.
    'yorum_link'   => env('GOOGLE_YORUM_LINK', 'https://share.google/erQo7SW7yGZpxS6s4'),
    'liste'        => [],
];
