<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendOrderConfirmationNotification implements ShouldQueue
{
    public int $tries = 3;

    public array $backoff = [10, 60];

    public function handle(OrderPlaced $event): void
    {
        Log::info('Order confirmation notification queued.', [
            'order_id' => $event->order->id,
        ]);
    }

    public function failed(
        OrderPlaced $event,
        Throwable $exception
    ): void {
        Log::error('Order confirmation notification failed.', [
            'order_id' => $event->order->id,
            'exception' => $exception->getMessage(),
        ]);
    }
}
