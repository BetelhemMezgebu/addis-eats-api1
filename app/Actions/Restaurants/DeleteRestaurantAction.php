<?php

namespace App\Actions\Restaurants;

use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class DeleteRestaurantAction
{
    public function execute(Restaurant $restaurant): void
    {
        DB::transaction(function () use ($restaurant) {
            $restaurant->delete();
        });
    }
}
