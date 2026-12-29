<?php

namespace App\Queries;

use App\Models\Restaurant;

class ShowRestaurantQuery
{
    public function execute(Restaurant $restaurant): Restaurant
    {
        return $restaurant;
    }
}