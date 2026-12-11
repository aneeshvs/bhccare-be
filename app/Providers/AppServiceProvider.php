<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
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
        // Test environments: MAIL_REDIRECT_TO sends every email to that one address
        // (the PHP app does the same). Production leaves it unset: nothing changes.
        if ($redirect = getenv('MAIL_REDIRECT_TO')) {
            Mail::alwaysTo($redirect);
        }

        //
    }
}
