<?php

namespace App\Providers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pembaruan real time: setiap data berubah, nomor versi naik dan halaman yang terbuka memuat ulang isinya.
        Event::listen(['eloquent.saved: *', 'eloquent.deleted: *'], function () {
            Cache::add('versi_data', 0);
            Cache::increment('versi_data');
        });
    }
}
