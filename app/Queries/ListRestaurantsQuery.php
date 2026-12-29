<?php

namespace App\Queries;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Collection;

class ListRestaurantsQuery
{
    public function execute(): Collection
    {
        return Restaurant::query()->get();
    }
}
