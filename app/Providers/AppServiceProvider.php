<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer(['backend.*', 'livewire.backend.*'], function ($view) {
            static $setting = false;
            if ($setting === false) {
                $setting = Schema::hasTable('settings') ? Setting::find(1) : null;
            }
            $view->with('siteSetting', $setting ?? new Setting());
        });
    }
}
