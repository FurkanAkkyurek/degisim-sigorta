<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Üst menü, alt bilgi ve formlar her sayfada branş listesine ihtiyaç duyar.
        View::share('branslar', config('branslar'));
    }
}
