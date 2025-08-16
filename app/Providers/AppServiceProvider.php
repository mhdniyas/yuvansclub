<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        // Define authorization gates
        Gate::define('admin-access', function ($user) {
            return $user->roles()->whereIn('name', ['president', 'secretary', 'executive'])->exists();
        });

        Gate::define('financial-access', function ($user) {
            return $user->roles()->whereIn('name', ['president', 'secretary', 'treasurer'])->exists();
        });

        Gate::define('full-admin', function ($user) {
            return $user->roles()->whereIn('name', ['president', 'secretary'])->exists();
        });
    }
}
