<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ApiQuery
{
    public static function applySort(
        Builder $query,
        Request $request,
        array $allowed,
        string $default
    ): Builder {
        $sort = $request->input('sort', $default);

        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';

        $column = ltrim($sort, '-');

        if (!in_array($column, $allowed, true)) {
            $column = $default;
            $direction = 'asc';
        }

        return $query->orderBy($column, $direction);
    }

    public static function perPage(
        Request $request,
        int $default = 15,
        int $max = 100
    ): int {
        return min(
            max((int) $request->input('per_page', $default), 1),
            $max
        );
    }
}
