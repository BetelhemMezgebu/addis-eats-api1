<?php

namespace App\Actions\Payments;

use App\Events\PaymentConfirmed;
use App\Exceptions\DomainConflictException;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;

class ConfirmPaymentAction
{
    public function execute(
        string $reference,
        int $orderId,
        int $amount,
        string $gateway = 'telebirr'
    ): PaymentTransaction {
        return DB::transaction(function () use (
            $reference,
            $orderId,
            $amount,
            $gateway
        ) {
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($orderId);

            $payment = PaymentTransaction::query()
                ->where('reference', $reference)
                ->lockForUpdate()
                ->first();

            if (
                $payment !== null
                && (int) $payment->order_id !== (int) $order->id
            ) {
                throw new DomainConflictException(
                    'PAYMENT_REFERENCE_CONFLICT',
                    'This payment reference belongs to another order.'
                );
            }

            // Always validate the incoming amount, including retries.
            if ($amount !== (int) $order->total_amount) {
                throw new DomainConflictException(
                    'PAYMENT_AMOUNT_MISMATCH',
                    'Payment amount does not match the order total.'
                );
            }

            if ($payment !== null && $payment->status === 'paid') {
                if ((int) $payment->amount !== $amount) {
                    throw new DomainConflictException(
                        'PAYMENT_AMOUNT_MISMATCH',
                        'Payment amount does not match the recorded payment.'
                    );
                }

                return $payment->load('order');
            }

            if ($payment === null) {
                $payment = PaymentTransaction::create([
                    'order_id' => $order->id,
                    'gateway' => $gateway,
                    'reference' => $reference,
                    'amount' => $amount,
                    'status' => 'paid',
                    'processed_at' => now(),
                ]);
            } else {
                $payment->update([
                    'amount' => $amount,
                    'status' => 'paid',
                    'processed_at' => now(),
                ]);
            }

            DB::afterCommit(function () use ($payment) {
                PaymentConfirmed::dispatch($payment);
            });

            return $payment->fresh('order');
        }, attempts: 3);
    }
}
