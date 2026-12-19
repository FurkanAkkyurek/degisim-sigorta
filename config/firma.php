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
    'soz'       => 'Acente değil, yol arkadaşı.',
    'soz2'      => 'Siz sorun, biz yanınızda olalım.',
    'web'       => 'karamandegisimsigorta.com',

    // Instagram paylaşımlarındaki değerler
    'degerler'  => ['Ulaşılabilir', 'Bilgili', 'Sorumluluk sahibi', 'Operasyonel gücü yüksek', 'Temsil gücü yüksek', 'Dünyanın en büyük şirketlerinin temsilcisi'],

    'telefon'       => '444 88 49',
    'telefon_link'  => '4448849',

    // Ör. '905xxxxxxxxx' — boşsa WhatsApp düğmeleri gizlenir.
    // Instagram duyurusu: WhatsApp hattı da 444 88 49.
    'whatsapp'  => env('FIRMA_WHATSAPP', '904448849'),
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

    // Açık/kapalı rozeti için: haftanın günü (1=Pzt … 7=Paz) => [açılış, kapanış]
    'saat_kural' => [1 => ['08:30', '18:00'], 2 => ['08:30', '18:00'], 3 => ['08:30', '18:00'], 4 => ['08:30', '18:00'], 5 => ['08:30', '18:00'], 6 => ['09:00', '13:00']],

    // Teklif formları bu adrese e-posta olarak gönderilir (MAIL_* ayarları yapılmışsa).
    // Her durumda storage/app/teklifler.jsonl dosyasına da kaydedilir.
    'teklif_eposta' => env('TEKLIF_EPOSTA', ''),

    'imza' => ['Fuli Creative tarafından yapılmıştır', 'https://fulicreative.com/'],
];
