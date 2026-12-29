<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRestaurantRequest;
use App\Http\Requests\UpdateRestaurantRequest;
use App\Http\Resources\RestaurantResource;
use App\Models\Restaurant;
use App\Queries\ListRestaurantsQuery;
use App\Queries\ShowRestaurantQuery;
use App\Actions\Restaurants\CreateRestaurantAction;
use App\Actions\Restaurants\UpdateRestaurantAction;
use App\Actions\Restaurants\DeleteRestaurantAction;

class RestaurantController extends Controller
{
    // Display all restaurants.
    public function index(ListRestaurantsQuery $listRestaurants)
    {
        $restaurants = $listRestaurants->execute();

        return RestaurantResource::collection($restaurants);
    }

    // Create a restaurant.
    public function store(
        StoreRestaurantRequest $request,
        CreateRestaurantAction $createRestaurant
    ) {
        $restaurant = $createRestaurant->execute($request);

        return new RestaurantResource($restaurant);
    }

    // Display one restaurant.
    public function show(
        Restaurant $restaurant,
        ShowRestaurantQuery $showRestaurant
    ) {
        $restaurant = $showRestaurant->execute($restaurant);

        return new RestaurantResource($restaurant);
    }

    // Update a restaurant.
    public function update(
        UpdateRestaurantRequest $request,
        Restaurant $restaurant,
        UpdateRestaurantAction $updateRestaurant
    ) {
        $updatedRestaurant = $updateRestaurant->execute(
            $request,
            $restaurant
        );

        return new RestaurantResource($updatedRestaurant);
    }

    // Delete a restaurant.
    public function destroy(
        Restaurant $restaurant,
        DeleteRestaurantAction $deleteRestaurant
    ) {
        $deleteRestaurant->execute($restaurant);

        return response()->json([
            'message' => 'Restaurant deleted successfully.'
        ]);
    }
}
