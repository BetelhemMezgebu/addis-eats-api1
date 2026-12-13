<?php

namespace App\Http\Controllers\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRestaurantRequest;//for validating new restaurants
use App\Http\Requests\UpdateRestaurantRequest;//for validating updates
use App\Http\Resources\RestaurantResource;// for formatting API responses
use App\Models\Restaurant;// for database operations

class RestaurantController extends Controller
{
    public function index()
    {
        return RestaurantResource::collection(Restaurant::all());
    }

    public function store(StoreRestaurantRequest $request)
    {
        $restaurant = Restaurant::create($request->validated());

        return new RestaurantResource($restaurant);
    }

    public function show(Restaurant $restaurant)
    {
        return new RestaurantResource($restaurant);
    }

    public function update(UpdateRestaurantRequest $request, Restaurant $restaurant)
    {
        $restaurant->update($request->validated());

        return new RestaurantResource($restaurant);
    }

    public function destroy(Restaurant $restaurant)
    {
        $restaurant->delete();

        return response()->json([
            'message' => 'Restaurant deleted successfully.'
        ]);
    }
}
