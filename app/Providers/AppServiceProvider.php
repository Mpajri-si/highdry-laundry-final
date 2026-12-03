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
<<<<<<< HEAD
        //
=======
        \Illuminate\Pagination\Paginator::useBootstrapFive();
>>>>>>> 50fc6370342a2074ef0415a24af7e154cb59a969
    }
}
