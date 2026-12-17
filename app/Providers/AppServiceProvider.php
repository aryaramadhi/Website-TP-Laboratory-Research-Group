<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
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
        if (! $this->app->isLocal() && is_file(public_path('build/manifest.json'))) {
            Vite::useHotFile(storage_path('framework/vite.hot.disabled'));
        }
    }
}
