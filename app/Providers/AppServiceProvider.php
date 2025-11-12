<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Modules\Booking\Models\Booking;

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
    public function boot()
    {
        View::composer('*', function ($view) {
            if (auth()->check() && auth()->user()->role_id == 1) {
                $count = Booking::where('warn', '1')->count();
                $view->with('count', $count);
            } else {
                $count = Booking::where('warn', '2')->count();
                $view->with('count', $count);
            }
        });
    }
}
