<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

Artisan::command('gorseller:indir {--zorla : Var olan dosyaların üzerine yaz}', function () {
    File::ensureDirectoryExists(public_path('img'));

    foreach (config('gorseller') as $anahtar => $id) {
        $hedef = public_path("img/{$anahtar}.jpg");
        if (is_file($hedef) && ! $this->option('zorla')) {
            $this->line("  atlandı  {$anahtar}.jpg (zaten var)");
            continue;
        }

        $yanit = Http::timeout(30)->get("https://images.unsplash.com/{$id}", [
            'auto' => 'format', 'fm' => 'jpg', 'fit' => 'crop', 'w' => 1800, 'q' => 78,
        ]);

        if ($yanit->successful()) {
            File::put($hedef, $yanit->body());
            $this->info("  indi     {$anahtar}.jpg (".round(strlen($yanit->body()) / 1024).' KB)');
        } else {
            $this->error("  olmadı   {$anahtar} — HTTP {$yanit->status()}");
        }
    }
})->purpose('Sitedeki Unsplash fotoğraflarını public/img klasörüne indirir');
