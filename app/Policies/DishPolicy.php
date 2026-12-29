<?php

namespace App\Policies;

use App\Enum\UserRole;
use App\Models\Dish;
use App\Models\User;

class DishPolicy
{
    public function create(User $user, int $restaurantId): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $user->role === UserRole::RestaurantOwner
            && $user->restaurant_id !== null
            && $user->restaurant_id === $restaurantId;
    }

    public function update(User $user, Dish $dish): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $user->role === UserRole::RestaurantOwner
            && $user->restaurant_id !== null
            && $user->restaurant_id === $dish->restaurant_id;
    }

    public function delete(User $user, Dish $dish): bool
    {
        return $this->update($user, $dish);
    }
}