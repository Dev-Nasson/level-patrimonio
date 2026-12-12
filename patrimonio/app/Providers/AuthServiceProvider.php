<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Apenas o SuperAdmin tem bypass global; o Admin segue as permissões do ACL.
        Gate::before(function ($user, $ability) {
            try {
                return method_exists($user, 'hasRole') && $user->hasRole(User::ROLE_SUPER_ADMIN) ? true : null;
            } catch (\Throwable $e) {
                return null;
            }
        });
    }
}
