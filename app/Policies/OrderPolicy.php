<?php

namespace App\Policies;

use App\Enum\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    // Determine who can view an order.
    public function view(User $user, Order $order): bool
    {
        return $this->canAccessOrder($user, $order);
    }

    // Determine who can update an order's status.
    public function updateStatus(User $user, Order $order): bool
    {
        return $this->canAccessOrder($user, $order);
    }

    // Shared ownership and role check.
    private function canAccessOrder(User $user, Order $order): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if (
            $user->role === UserRole::Customer
            && $order->user_id === $user->id
        ) {
            return true;
        }

        if (
            $user->role === UserRole::RestaurantOwner
            && $user->restaurant_id !== null
            && $order->restaurant_id === $user->restaurant_id
        ) {
            return true;
        }

        return false;
    }
}
