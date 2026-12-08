<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Config;
use App\Models\Makers;
use Illuminate\Support\Facades\View;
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
        if (Schema::hasTable('configs')) {
            // Saari settings ko key aur value ki form mein fetch kar ke share kar dein
            $config = Config::pluck('value', 'key')->all();
            $makes = Makers::all();
            View::share('config', $config);
            View::share('makes', $makes);
        }
    }
}
