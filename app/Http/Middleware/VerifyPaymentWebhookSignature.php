<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPaymentWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('services.telebirr.webhook_secret');

        if (!$secret) {
            return response()->json([
                'message' => 'Payment webhook is not configured.',
            ], 503);
        }

        $signature = $request->header('X-Webhook-Signature');

        $expectedSignature = hash_hmac(
            'sha256',
            $request->getContent(),
            $secret
        );

        if (
            !$signature ||
            !hash_equals($expectedSignature, $signature)
        ) {
            return response()->json([
                'message' => 'Invalid payment webhook signature.',
            ], 401);
        }

        return $next($request);
    }
}
