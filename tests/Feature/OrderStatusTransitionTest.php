<?php

namespace Tests\Feature;

use App\Enum\UserRole;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_cannot_skip_status_transitions(): void
    {
        $customer = User::factory()->create([
            'role' => UserRole::Customer,
        ]);

        $restaurant = Restaurant::create([
            'name' => 'Test Restaurant',
            'address' => 'Hawassa',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'restaurant_id' => $restaurant->id,
            'status' => 'placed',
            'delivery_area' => 'Hawassa',
            'total_amount' => 1000,
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->patchJson("/api/v1/orders/{$order->id}/status", [
                'status' => 'delivered',
            ]);

        $response->assertStatus(409)
            ->assertJsonPath(
                'error.code',
                'INVALID_STATUS_TRANSITION'
            );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'placed',
        ]);
    }
}
