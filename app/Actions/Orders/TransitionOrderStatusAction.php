<?php

namespace App\Actions\Orders;

use App\Exceptions\DomainConflictException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class TransitionOrderStatusAction
{
    public function execute(Order $order, string $nextStatus): Order
    {
        return DB::transaction(function () use ($order, $nextStatus) {

            // Lock the order to prevent concurrent status changes.
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            $currentStatus = $lockedOrder->status;
            $next = $currentStatus::tryFrom($nextStatus);

            if ($next === null) {
                throw new DomainConflictException(
                    'INVALID_ORDER_STATUS',
                    'The requested order status is invalid.'
                );
            }

            // Check whether this transition is allowed.
            if (!$currentStatus->canTransitionTo($next)) {
                throw new DomainConflictException(
                    'INVALID_STATUS_TRANSITION',
                    "An order cannot move from {$currentStatus->value} to {$next->value}."
                );
            }

            $lockedOrder->update([
                'status' => $next,
            ]);

            return $lockedOrder->fresh([
                'customer',
                'restaurant',
                'items.dish',
            ]);
        }, attempts: 3);
    }
}
