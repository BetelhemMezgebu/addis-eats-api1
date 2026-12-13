<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexDishRequest;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Models\Dish;

class DishController extends Controller
{
    // Display dishes using validated filters.
    public function index(IndexDishRequest $request)
    {
        $filters = $request->filters();

        $query = Dish::query()
            ->with('restaurant')
            ->filter($filters);

        $sort = $filters['sort'] ?? 'name';
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        $dishes = $query
            ->orderBy($column, $direction)
            ->paginate($filters['per_page'] ?? 15);

        return response()->json([
            'data' => $dishes
        ], 200);
    }

    public function store(StoreDishRequest $request)
    {
        $dish = Dish::create($request->validated());

        return response()->json([
            'message' => 'Dish created successfully.',
            'data' => $dish
        ], 201);
    }

    public function show(Dish $dish)
    {
        $dish->load('restaurant');

        return response()->json([
            'data' => $dish
        ], 200);
    }

    public function update(UpdateDishRequest $request, Dish $dish)
    {
        $dish->update($request->validated());

        return response()->json([
            'message' => 'Dish updated successfully.',
            'data' => $dish
        ], 200);
    }

    public function destroy(Dish $dish)
    {
        $dish->delete();

        return response()->json([
            'message' => 'Dish deleted successfully.'
        ], 200);
    }
}
