<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('manage-roles', function (User $user): bool {
            return $user->is_active
                && strtolower((string) $user->role?->nama_role) === 'admin';
        });

        Gate::define('manage-master-data', function (User $user): bool {
            return $user->is_active
                && strtolower((string) $user->role?->nama_role) === 'admin';
        });

        Gate::define('make-booking', function (User $user): bool {
            return $user->is_active
                && strtolower((string) $user->role?->nama_role) === 'pelanggan';
        });

        Gate::define('give-review', function (User $user): bool {
            return $user->is_active
                && strtolower((string) $user->role?->nama_role) === 'pelanggan';
        });

        Gate::define('perform-service', function (User $user): bool {
            return $user->is_active
                && strtolower((string) $user->role?->nama_role) === 'petugas';
        });
    }
}