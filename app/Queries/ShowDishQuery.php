<?php

namespace App\Queries;

use App\Models\Dish;

class ShowDishQuery
{
    public function execute(Dish $dish): Dish
    {
        return $dish->load('restaurant');
    }
}
