<?php

use App\Http\Controllers\SayfaController;
use App\Http\Controllers\TeklifController;
use Illuminate\Support\Facades\Route;

$sayfalar = function () {
    Route::get('/', [SayfaController::class, 'anasayfa'])->name('anasayfa');
    Route::get('/sigortalar', [SayfaController::class, 'sigortalar'])->name('sigortalar');
    Route::get('/sigortalar/{slug}', [SayfaController::class, 'brans'])->name('brans');
    Route::get('/hakkimizda', [SayfaController::class, 'hakkimizda'])->name('hakkimizda');
    Route::get('/iletisim', [SayfaController::class, 'iletisim'])->name('iletisim');
    Route::view('/kvkk', 'kvkk')->name('kvkk');
    Route::view('/hasar-destek', 'hasar')->name('hasar');
    Route::view('/sss', 'sss')->name('sss');
    Route::view('/kampanya', 'kampanya')->name('kampanya');
};

// Türkçe (varsayılan) ve İngilizce (/en) aynı şablonları kullanır
Route::group([], $sayfalar);
Route::prefix('en')->name('en.')->middleware(\App\Http\Middleware\Ingilizce::class)->group($sayfalar);

Route::post('/teklif', [TeklifController::class, 'gonder'])
    ->middleware('throttle:6,1')
    ->name('teklif');

Route::get('/sitemap.xml', [SayfaController::class, 'sitemap'])->name('sitemap');
