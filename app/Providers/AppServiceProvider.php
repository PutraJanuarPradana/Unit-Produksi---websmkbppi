<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Jurusan;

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
        // Bagikan daftar jurusan ke navbar (layouts.app) untuk semua halaman
        View::composer('layouts.app', function ($view) {
            $view->with('navJurusans', Jurusan::orderBy('id')->get(['id', 'nama_jurusan']));
        });
    }
}
