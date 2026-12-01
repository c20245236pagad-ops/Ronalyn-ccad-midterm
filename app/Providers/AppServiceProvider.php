<?php

namespace App\Providers;

use App\Services\PasswordService;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
  
    public function register(): void
    {
        $this->app->singleton(PasswordService::class, function ($app) {
            return new PasswordService();
        });
    }
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}

