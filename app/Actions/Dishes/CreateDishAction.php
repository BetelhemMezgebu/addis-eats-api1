<?php

namespace App\Actions\Dishes;

use App\Models\Dish;
use App\Http\Requests\StoreDishRequest;
use Illuminate\Support\Facades\DB;

class CreateDishAction
{
    public function execute(StoreDishRequest $request): Dish
    {
        return DB::transaction(function () use ($request) {
            $dish = Dish::create($request->validated());

            return $dish->load('restaurant');
        });
    }
}
