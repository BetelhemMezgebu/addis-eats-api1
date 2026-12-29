<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderPlacementTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_cannot_contain_dishes_from_different_restaurants(): void
    {
        $customer = User::factory()->create();

        $restaurantA = Restaurant::create([
            'name' => 'Restaurant A',
            'address' => 'Hawassa',
        ]);

        $restaurantB = Restaurant::create([
            'name' => 'Restaurant B',
            'address' => 'Addis Ababa',
        ]);

        $dishA = Dish::create([
            'name' => 'Pizza',
            'area' => 'Hawassa',
            'price' => 500,
            'restaurant_id' => $restaurantA->id,
        ]);

        $dishB = Dish::create([
            'name' => 'Burger',
            'area' => 'Addis Ababa',
            'price' => 700,
            'restaurant_id' => $restaurantB->id,
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/v1/orders', [
                'restaurant_id' => $restaurantA->id,
                'delivery_area' => 'Hawassa',
                'items' => [
                    [
                        'dish_id' => $dishA->id,
                        'quantity' => 2,
                    ],
                    [
                        'dish_id' => $dishB->id,
                        'quantity' => 1,
                    ],
                ],
            ]);

        $response->assertStatus(409)
            ->assertJsonPath('error.code', 'MIXED_RESTAURANTS');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_customer_cannot_manipulate_order_total(): void
    {
        $customer = User::factory()->create();

        $restaurant = Restaurant::create([
            'name' => 'Test Restaurant',
            'address' => 'Hawassa',
        ]);

        $dish = Dish::create([
            'name' => 'Pizza',
            'area' => 'Hawassa',
            'price' => 500,
            'restaurant_id' => $restaurant->id,
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/v1/orders', [
                'restaurant_id' => $restaurant->id,
                'delivery_area' => 'Hawassa',

                // A fake total supplied by the customer.
                'total_amount' => 1,

                'items' => [
                    [
                        'dish_id' => $dish->id,
                        'quantity' => 2,
                    ],
                ],
            ]);

        $response->assertCreated();

        // The correct total is 500 × 2 = 1000.
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'restaurant_id' => $restaurant->id,
            'total_amount' => 1000,
        ]);
    }
}
