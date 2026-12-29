<?php

namespace App\Actions\Restaurants;

use App\Http\Requests\StoreRestaurantRequest;
use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class CreateRestaurantAction
{
    public function execute(StoreRestaurantRequest $request): Restaurant
    {
        return DB::transaction(function () use ($request) {
            return Restaurant::create($request->validated());
        });
    }
}
