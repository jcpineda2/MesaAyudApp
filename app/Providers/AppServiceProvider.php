<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        Gate::before(function ($usuario, string $ability) {
            if (method_exists($usuario, 'esSuperAdministrador') && $usuario->esSuperAdministrador()) {
                return true;
            }

            return null;
        });
    }
}
