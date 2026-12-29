<?php

namespace App\Http\Controllers\V1;

use App\Actions\Payments\ConfirmPaymentAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PaymentWebhookController extends Controller
{
    public function __invoke(
        Request $request,
        ConfirmPaymentAction $confirmPayment
    ): JsonResponse {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'amount' => ['required', 'integer', 'min:0'],
            'gateway' => ['sometimes', 'string', 'max:50'],
        ]);

        $payment = $confirmPayment->execute(
            $validated['reference'],
            (int) $validated['order_id'],
            (int) $validated['amount'],
            $validated['gateway'] ?? 'telebirr'
        );

        return response()->json([
            'message' => 'Payment confirmed successfully.',
            'data' => [
                'reference' => $payment->reference,
                'order_id' => $payment->order_id,
                'amount' => $payment->amount,
                'status' => $payment->status,
                'processed_at' => $payment->processed_at,
            ],
        ], 200);
    }
}
