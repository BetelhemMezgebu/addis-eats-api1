<?php

namespace App\Queries;

use App\Http\Requests\IndexDishRequest;
use App\Models\Dish;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListDishesQuery
{
    public function execute(IndexDishRequest $request): LengthAwarePaginator
    {
        $query = Dish::query()
            ->with('restaurant:id,name,phone')
            ->filter($request->filters());

        // Apply role-based visibility to authenticated users.
        if ($user = $request->user()) {
            $query->visibleTo($user);
        }

        ApiQuery::applySort(
            $query,
            $request,
            ['name', 'price'],
            'name'
        );

        return $query->paginate(
            ApiQuery::perPage($request)
        );
    }
}
