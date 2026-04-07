<?php

namespace App\Providers;

use App\Models\boards;
use App\Models\inventory_transactions;
use App\Models\locations;
use App\Models\materials;
use App\Models\User;
use App\Policies\BoardsPolicy;
use App\Policies\InventoryTransactionsPolicy;
use App\Policies\LocationsPolicy;
use App\Policies\MaterialsPolicy;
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
        boards::class => BoardsPolicy::class,
        inventory_transactions::class => InventoryTransactionsPolicy::class,
        locations::class => LocationsPolicy::class,
        materials::class => MaterialsPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('manage-users', function (User $user) {
            return $user->isAdmin();
        });
    }
}
