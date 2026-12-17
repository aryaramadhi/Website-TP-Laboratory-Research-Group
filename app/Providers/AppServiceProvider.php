<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (! $this->app->isLocal() && is_file(public_path('build/manifest.json'))) {
            Vite::useHotFile(storage_path('framework/vite.hot.disabled'));
        }

        View::composer('*', function ($view): void {
            if (!array_key_exists('siteSettings', $view->getData())) {
                $view->with('siteSettings', SiteSetting::getStructured());
            }
        });
    }
}
