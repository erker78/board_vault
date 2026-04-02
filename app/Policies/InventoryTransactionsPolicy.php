<?php

namespace App\Policies;

use App\Models\User;
use App\Models\inventory_transactions;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryTransactionsPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\inventory_transactions  $inventoryTransactions
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, inventory_transactions $inventoryTransactions)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\inventory_transactions  $inventoryTransactions
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, inventory_transactions $inventoryTransactions)
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\inventory_transactions  $inventoryTransactions
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, inventory_transactions $inventoryTransactions)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\inventory_transactions  $inventoryTransactions
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, inventory_transactions $inventoryTransactions)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\inventory_transactions  $inventoryTransactions
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, inventory_transactions $inventoryTransactions)
    {
        //
    }
}
