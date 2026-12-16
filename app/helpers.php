<?php

if (! function_exists('gorsel')) {
    /**
     * Bir görsel anahtarının adresini döndürür: public/img/{anahtar}.jpg varsa onu,
     * yoksa Unsplash'teki özgün fotoğrafı (istenen genişlikte).
     */
    function gorsel(string $anahtar, int $genislik = 1600): string
    {
        $yerel = public_path("img/{$anahtar}.jpg");
        if (is_file($yerel)) {
            return asset("img/{$anahtar}.jpg").'?v='.filemtime($yerel);
        }

        $id = config("gorseller.{$anahtar}");

        return $id
            ? "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$genislik}&q=78"
            : asset('img/yok.svg');
    }
}
