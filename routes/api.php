
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\RestaurantController;
use App\Http\Controllers\V1\DishController;

Route::prefix('v1')->group(function () {
    Route::apiResource('restaurants', RestaurantController::class);

    Route::apiResource('dishes', DishController::class)
        ->whereNumber('dish');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
