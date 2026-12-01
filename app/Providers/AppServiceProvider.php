<?php

namespace App\Providers;

<<<<<<< HEAD
use App\Services\PasswordService;
=======
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
<<<<<<< HEAD
  
    public function register(): void
    {
        $this->app->singleton(PasswordService::class, function ($app) {
            return new PasswordService();
        });
    }
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }
    }
}

=======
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
        //
    }
}
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
