<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;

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
        view()->composer('*', function ($view) {
            if (Schema::hasTable('site_settings')) {
                $view->with('siteSettings', SiteSetting::first() ?? new SiteSetting());
            } else {
                $view->with('siteSettings', new SiteSetting());
            }
        });
    }
}
