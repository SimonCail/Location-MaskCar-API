<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::define('admin', fn($user) => $user->role === 'admin');

        Gate::define('agent', fn($user) => $user->role === 'agent');

        Gate::define('client', fn($user) => $user->role === 'client');

        Gate::define('creer-reservation', fn($user) => in_array($user->role, ['agent', 'client']));

        Gate::define('edit-reservation', fn($user) => $user->role === 'agent');

        Gate::define('consult-reservations', fn($user) => in_array($user->role, ['agent', 'client']));

        Gate::define('effec-retour-retrait', fn($user) => $user->role === 'agent');

        Gate::define('ajout-avenant', fn($user) => $user->role === 'agent');

        Gate::define('access-totale', fn($user) => $user->role === 'admin');
    }
}
