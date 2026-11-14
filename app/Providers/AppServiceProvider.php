<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use App\Models\Footer;
use App\Models\Settings;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('partials.footer', function ($view) {
            $footer = Footer::where('is_active', 1)->get();
            $view->with('footer', $footer);
        });

        View::composer('*', function ($view) {

            $settings = Cache::rememberForever('global_settings', function () {
                return Settings::pluck('value', 'key')->toArray();
            });

            $view->with('globalSettings', $settings);
        });
    }
}
