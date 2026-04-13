<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Footer;
use App\Models\Menu;
class MenuServiceProvider extends ServiceProvider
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
        View::composer('partials.navbar', function ($view) {
            $menu_items = Menu::whereNull('parent_id')->with('childrenRecursive')->orderBy('order')->get();
            $view->with('menu_items', $menu_items);
        });
    }
}
