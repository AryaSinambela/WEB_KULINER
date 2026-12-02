<?php

namespace App\Providers;

use App\Services\TobaPlatformBootstrap;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (!$this->app->runningInConsole()) {
            try {
                TobaPlatformBootstrap::ensureReady();
            } catch (\Throwable $e) {
                // Abaikan bila koneksi database belum aktif saat inisialisasi awal.
            }
        }
    }
}
