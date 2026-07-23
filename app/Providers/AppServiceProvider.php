<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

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
        // Fix for older MySQL / WAMP key length issue
        Schema::defaultStringLength(191);

        // Meta WhatsApp API Rate Limiting (Throttle to 50 requests per second)
        RateLimiter::for('whatsapp_api', function ($job) {
            return Limit::perSecond(50);
        });
    }
}
