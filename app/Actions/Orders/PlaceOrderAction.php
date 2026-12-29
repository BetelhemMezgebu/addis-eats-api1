<?php

namespace App\Actions\Orders;

use App\Enum\OrderStatus;
use App\Events\OrderPlaced;
use App\Exceptions\DomainConflictException;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PlaceOrderAction
{
    public function execute(
        User $customer,
        int $restaurantId,
        string $deliveryArea,
        array $items
    ): Order {
        return DB::transaction(function () use (
            $customer,
            $restaurantId,
            $deliveryArea,
            $items
        ) {
            $dishIds = collect($items)
                ->pluck('dish_id')
                ->unique()
                ->values();

            // Lock requested dishes while calculating prices.
            $dishes = Dish::query()
                ->whereKey($dishIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($dishes->count() !== $dishIds->count()) {
                throw new DomainConflictException(
                    'DISH_NOT_AVAILABLE',
                    'One or more requested dishes are unavailable.'
                );
            }

            foreach ($dishes as $dish) {
                if ($dish->restaurant_id !== $restaurantId) {
                    throw new DomainConflictException(
                        'MIXED_RESTAURANTS',
                        'All dishes in an order must belong to the same restaurant.'
                    );
                }
            }

            $totalAmount = 0;

            foreach ($items as $item) {
                $dish = $dishes->get($item['dish_id']);
                $quantity = (int) $item['quantity'];
                $unitPrice = (int) $dish->price;

                $totalAmount += $unitPrice * $quantity;
            }

            $order = Order::create([
                'user_id' => $customer->id,
                'restaurant_id' => $restaurantId,
                'status' => OrderStatus::Placed,
                'delivery_area' => $deliveryArea,
                'total_amount' => $totalAmount,
            ]);

            foreach ($items as $item) {
                $dish = $dishes->get($item['dish_id']);
                $quantity = (int) $item['quantity'];
                $unitPrice = (int) $dish->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'dish_id' => $dish->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice * $quantity,
                ]);
            }

            $order = $order->load([
                'customer',
                'restaurant',
                'items.dish',
            ]);

            // Dispatch only after the transaction commits.
            DB::afterCommit(function () use ($order) {
                OrderPlaced::dispatch($order);
            });

            return $order;
        }, attempts: 3);
    }
}
