<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\V1\AuthController;
use App\Http\Controllers\V1\RestaurantController;
use App\Http\Controllers\V1\DishController;
use App\Http\Controllers\V1\OrderController;
use App\Http\Controllers\V1\OrderStatusController;
use App\Http\Controllers\V1\PaymentWebhookController;

use App\Http\Middleware\VerifyPaymentWebhookSignature;

// Public authentication routes.
Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public payment webhook protected by signature verification.
Route::post('/v1/webhooks/telebirr', PaymentWebhookController::class)
    ->middleware(VerifyPaymentWebhookSignature::class);

// Public browsing routes.
Route::prefix('v1')->group(function () {
    Route::apiResource('dishes', DishController::class)
        ->only(['index', 'show'])
        ->whereNumber('dish');

    Route::apiResource('restaurants', RestaurantController::class)
        ->only(['index', 'show']);
});

// Public health check.
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is running.',
    ]);
});

// Protected API routes.
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('dishes', DishController::class)
        ->except(['index', 'show'])
        ->whereNumber('dish');

    Route::apiResource('restaurants', RestaurantController::class)
        ->except(['index', 'show']);

    // Order endpoints.
    Route::get('/orders', [OrderController::class, 'index']);

    Route::post('/orders', [OrderController::class, 'store']);

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->whereNumber('order');

    // Order status transition.
    Route::patch('/orders/{order}/status', OrderStatusController::class)
        ->whereNumber('order');

    // Current authenticated user.
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
