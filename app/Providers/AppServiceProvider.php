<?php

namespace App\Providers;

use App\Models\User;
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
        Gate::define('internal', fn (User $user) => in_array(
            $user->role, [User::ROLE_ADMIN, User::ROLE_USER, 'manager', 'staff'], true
        ));
        Gate::define('operational-access', fn (User $user) => in_array(
            $user->role, [User::ROLE_ADMIN, 'manager', 'staff'], true
        ));
        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('manage-meja', fn (User $user) => $user->isAdmin() || $user->role === 'manager');
    }
}
