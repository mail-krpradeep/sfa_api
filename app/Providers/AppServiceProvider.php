<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider {

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        auth()->loginUsingId(1);
        require_once base_path('app/Http/helpers.php');
    }
}
