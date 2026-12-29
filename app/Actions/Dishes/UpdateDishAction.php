<?php

namespace App\Actions\Dishes;

use App\Http\Requests\UpdateDishRequest;
use App\Models\Dish;
use Illuminate\Support\Facades\DB;

class UpdateDishAction
{
    public function execute(UpdateDishRequest $request, Dish $dish): Dish
    {
        return DB::transaction(function () use ($request, $dish) {
            $dish->update($request->validated());

            return $dish->load('restaurant');
        });
    }
}
