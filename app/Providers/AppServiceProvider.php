<?php

namespace App\Providers;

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
        $locale = config('app.locale');

        if (request()->hasCookie('locale')) {
            $cookieLocale = request()->cookie('locale');
            if (in_array($cookieLocale, ['en', 'fr', 'ar'])) {
                $locale = $cookieLocale;
            }
        }

        app()->setLocale($locale);
    }
}
