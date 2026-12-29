<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexDishRequest;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Models\Dish;
use App\Queries\ListDishesQuery;
use App\Queries\ShowDishQuery;
use App\Actions\Dishes\CreateDishAction;
use App\Actions\Dishes\UpdateDishAction;
use App\Actions\Dishes\DeleteDishAction;
use Illuminate\Support\Facades\Gate;

class DishController extends Controller
{
    public function index(
        IndexDishRequest $request,
        ListDishesQuery $listDishes
    ) {
        $dishes = $listDishes->execute($request);

        return response()->json([
            'data' => $dishes
        ], 200);
    }

    public function store(
        StoreDishRequest $request,
        CreateDishAction $createDish
    ) {
        $restaurantId = (int) $request->validated('restaurant_id');

        Gate::authorize('create', [Dish::class, $restaurantId]);

        $dish = $createDish->execute($request);

        return response()->json([
            'message' => 'Dish created successfully.',
            'data' => $dish
        ], 201);
    }

    public function show(
        Dish $dish,
        ShowDishQuery $showDish
    ) {
        $dish = $showDish->execute($dish);

        return response()->json([
            'data' => $dish
        ], 200);
    }

    public function update(
        UpdateDishRequest $request,
        Dish $dish,
        UpdateDishAction $updateDish
    ) {
        Gate::authorize('update', $dish);

        $updatedDish = $updateDish->execute($request, $dish);

        return response()->json([
            'message' => 'Dish updated successfully.',
            'data' => $updatedDish
        ], 200);
    }

    public function destroy(
        Dish $dish,
        DeleteDishAction $deleteDish
    ) {
        Gate::authorize('delete', $dish);

        $deleteDish->execute($dish);

        return response()->json([
            'message' => 'Dish deleted successfully.'
        ], 200);
    }
}