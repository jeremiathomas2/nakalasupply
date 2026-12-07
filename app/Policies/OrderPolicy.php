<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view orders in the admin panel.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('orders.view');
    }

    /**
     * Determine whether the user can view the specified order.
     */
    public function view(User $user, Order $order): bool
    {
        return $order->user_id === $user->id || $user->can('orders.view');
    }

    /**
     * Determine whether the user can update the specified order.
     */
    public function update(User $user, Order $order): bool
    {
        return $user->can('orders.update');
    }

    /**
     * Determine whether the user can create orders in the admin panel.
     */
    public function create(User $user): bool
    {
        return $user->can('orders.create');
    }

    /**
     * Determine whether the user can delete (cancel) an order.
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->can('orders.cancel');
    }
}
