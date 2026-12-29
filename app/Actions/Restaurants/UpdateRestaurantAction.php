<?php

namespace App\Actions\Restaurants;

use App\Http\Requests\UpdateRestaurantRequest;
use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class UpdateRestaurantAction
{
    public function execute(
        UpdateRestaurantRequest $request,
        Restaurant $restaurant
    ): Restaurant {
        return DB::transaction(function () use ($request, $restaurant) {
            $restaurant->update($request->validated());

            return $restaurant;
        });
    }
}
