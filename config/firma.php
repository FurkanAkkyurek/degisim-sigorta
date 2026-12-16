<?php

/*
|--------------------------------------------------------------------------
| Değişim Sigorta — firma bilgileri
|--------------------------------------------------------------------------
| Sitede görünen tüm iletişim bilgileri buradan gelir. Boş bırakılan alanlar
| (ör. whatsapp, eposta) sitede otomatik gizlenir.
*/

return [
    'ad'        => 'Değişim Sigorta',
    'unvan'     => 'Karaman Değişim Sigorta ve Aracılık Hizmetleri',
    'slogan'    => "Karaman'da trafik, kasko, DASK, konut ve sağlık sigortası",

    'telefon'       => '444 88 49',
    'telefon_link'  => '4448849',

    // Ör. '905xxxxxxxxx' — boşsa WhatsApp düğmeleri gizlenir.
    'whatsapp'  => env('FIRMA_WHATSAPP', ''),
    'eposta'    => env('FIRMA_EPOSTA', ''),
    'instagram' => 'degisimsigortaa',

    'adres'     => 'Kirişçi Mah., Mezbaha Cd. No: 27/A',
    'ilce_il'   => '70100 Karaman Merkez / Karaman',
    'lat'       => 37.184151,
    'lng'       => 33.222481,

    // Google'da açılış saati 08:30 görünüyor; kapanış saatleri işletmeden teyit edilmeli.
    'saatler'   => [
        ['Pazartesi – Cuma', '08:30 – 18:00'],
        ['Cumartesi', '09:00 – 13:00'],
        ['Pazar', 'Kapalı'],
    ],

    // Teklif formları bu adrese e-posta olarak gönderilir (MAIL_* ayarları yapılmışsa).
    // Her durumda storage/app/teklifler.jsonl dosyasına da kaydedilir.
    'teklif_eposta' => env('TEKLIF_EPOSTA', ''),

    'imza' => ['Fuli Creative tarafından yapılmıştır', 'https://fulicreative.com/'],
];
