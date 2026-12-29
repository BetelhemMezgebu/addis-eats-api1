<?php

namespace Tests\Feature;

use App\Actions\Orders\PlaceOrderAction;
use App\Enum\OrderStatus;
use App\Enum\UserRole;
use App\Events\OrderPlaced;
use App\Models\Dish;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OrderPlacedEventTest extends TestCase
{
    use DatabaseMigrations;

    public function test_order_placed_event_is_dispatched_after_transaction_commits(): void
    {
        Event::fake([OrderPlaced::class]);

        $customer = User::factory()->create([
            'role' => UserRole::Customer,
        ]);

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

        $order = app(PlaceOrderAction::class)->execute(
            $customer,
            $restaurant->id,
            'Hawassa',
            [
                [
                    'dish_id' => $dish->id,
                    'quantity' => 2,
                ],
            ]
        );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $customer->id,
            'total_amount' => 1000,
            'status' => OrderStatus::Placed->value,
        ]);

        Event::assertDispatchedTimes(OrderPlaced::class, 1);

        Event::assertDispatched(
            OrderPlaced::class,
            fn (OrderPlaced $event) => $event->order->id === $order->id
        );
    }
}
