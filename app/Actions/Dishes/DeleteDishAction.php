<?php

namespace App\Actions\Dishes;

use App\Models\Dish;
use Illuminate\Support\Facades\DB;

class DeleteDishAction
{
    public function execute(Dish $dish): void
    {
        DB::transaction(function () use ($dish) {
            $dish->delete();
        });
    }
}
