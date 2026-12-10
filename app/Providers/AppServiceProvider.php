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
            $footer_styles = Settings::where([
                'is_active' => 1,
                'key' => 'footer'
            ])->first();
            $view->with([
                'footer' => $footer,
                'footer_styles' => $footer_styles
            ]);
        });
        View::composer('partials.navbar', function ($view) {
            $navbar = Settings::where([
                'is_active' => 1,
                'key' => 'nav'
            ])->first();
            $view->with('navbar', $navbar);
        });

        View::composer('*', function ($view) {

            $settings = Cache::rememberForever('global_settings', function () {
                // return Settings::pluck('value', 'key')->toArray();
                return Settings::all()->keyBy('key');
            });

            $view->with('globalSettings', $settings);
        });
    }
}
