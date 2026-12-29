<?php

namespace Tests\Feature;

use App\Enum\UserRole;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleBasedAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_dish(): void
    {
        $restaurant = Restaurant::create([
            'name' => 'Test Restaurant',
            'address' => 'Hawassa',
        ]);

        $response = $this->postJson('/api/v1/dishes', [
            'name' => 'Test Dish',
            'area' => 'Hawassa',
            'price' => 500,
            'restaurant_id' => $restaurant->id,
        ]);

        $response->assertUnauthorized();
    }

    public function test_customer_cannot_update_dish(): void
    {
        $customer = User::factory()->create();
        $customer->refresh();

        $restaurant = Restaurant::create([
            'name' => 'Test Restaurant',
            'address' => 'Hawassa',
        ]);

        $dish = Dish::create([
            'name' => 'Test Dish',
            'area' => 'Hawassa',
            'price' => 500,
            'restaurant_id' => $restaurant->id,
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->patchJson("/api/v1/dishes/{$dish->id}", [
                'name' => 'Updated Dish',
                'area' => 'Hawassa',
            ]);

        $response->assertForbidden();
    }

    public function test_restaurant_owner_cannot_update_another_restaurants_dish(): void
    {
        $restaurantA = Restaurant::create([
            'name' => 'Restaurant A',
            'address' => 'Hawassa',
        ]);

        $restaurantB = Restaurant::create([
            'name' => 'Restaurant B',
            'address' => 'Addis Ababa',
        ]);

        $ownerA = User::factory()->create();

        $ownerA->forceFill([
            'role' => UserRole::RestaurantOwner,
            'restaurant_id' => $restaurantA->id,
        ])->save();

        $ownerA->refresh();

        $dishB = Dish::create([
            'name' => 'Restaurant B Dish',
            'area' => 'Addis Ababa',
            'price' => 700,
            'restaurant_id' => $restaurantB->id,
        ]);

        $response = $this->actingAs($ownerA, 'sanctum')
            ->patchJson("/api/v1/dishes/{$dishB->id}", [
                'name' => 'Unauthorized Update',
                'area' => 'Addis Ababa',
            ]);

        $response->assertForbidden();
    }

    public function test_customer_cannot_assign_themselves_admin_role(): void
    {
        $user = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->assertSame(UserRole::Customer, $user->fresh()->role);
    }

    public function test_customer_can_only_view_their_own_orders(): void
    {
        $customerA = User::factory()->create();
        $customerA->refresh();

        $customerB = User::factory()->create();

        $restaurant = Restaurant::create([
            'name' => 'Test Restaurant',
            'address' => 'Hawassa',
        ]);

        $orderA = Order::create([
            'user_id' => $customerA->id,
            'restaurant_id' => $restaurant->id,
            'status' => 'placed',
            'delivery_area' => 'Hawassa',
            'total_amount' => 1000,
        ]);

        $orderB = Order::create([
            'user_id' => $customerB->id,
            'restaurant_id' => $restaurant->id,
            'status' => 'placed',
            'delivery_area' => 'Hawassa',
            'total_amount' => 2000,
        ]);

        $this->actingAs($customerA, 'sanctum')
            ->getJson('/api/v1/orders')
            ->assertOk()
            ->assertJsonFragment(['id' => $orderA->id])
            ->assertJsonMissing(['id' => $orderB->id]);

        $this->actingAs($customerA, 'sanctum')
            ->getJson("/api/v1/orders/{$orderB->id}")
            ->assertForbidden();
    }
}
