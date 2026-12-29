<?php

namespace App\Models;

use App\Enum\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dish extends Model
{
    protected $fillable = [
        'name',
        'area',
        'description',
        'price',
        'restaurant_id',
        'is_fasting',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    // Filter dishes by area.
    public function scopeInArea(Builder $query, string $area): void
    {
        $query->where('area', $area);
    }

    // Filter dishes by maximum price in santim.
    public function scopeMaxPrice(Builder $query, int $santim): void
    {
        $query->where('price', '<=', $santim);
    }

    // Return only fasting dishes.
    public function scopeFastingOnly(Builder $query): void
    {
        $query->where('is_fasting', true);
    }

    // Combine all available filters.
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when(
                $filters['area'] ?? null,
                fn ($query, $area) => $query->inArea($area)
            )
            ->when(
                $filters['max_price'] ?? null,
                fn ($query, $price) => $query->maxPrice($price)
            )
            ->when(
                $filters['fasting'] ?? false,
                fn ($query) => $query->fastingOnly()
            );
    }

    // Control which dishes a user can see.
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return match ($user->role) {
            UserRole::Admin,
            UserRole::Customer => $query,

            UserRole::RestaurantOwner => $query->where(
                'restaurant_id',
                $user->restaurant_id ?? -1
            ),
        };
    }
}
