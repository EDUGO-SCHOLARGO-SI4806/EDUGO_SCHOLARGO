<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\Fr09Pendaftaran;
use App\Models\Pendaftaran;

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
        // URL dokumen memakai tabel pendaftaran FR-09 yang terpisah dari pendaftarans.
        Route::bind('pendaftaran', function ($value, $route) {
            $model = $route->named('pendaftaran.dokumen.*', 'pendaftaran.dokumen-terkirim.*', 'pendaftaran.lampiran.*')
                ? Fr09Pendaftaran::class
                : Pendaftaran::class;

            return $model::query()->findOrFail($value);
        });
    }
}
