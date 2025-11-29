<?php

namespace Rawnoq\Enum\Concerns;

use BackedEnum;
use Illuminate\Database\Eloquent\Builder;

/**
 * Trait providing query scopes for enum-backed model attributes.
 * 
 * Use this trait in your Eloquent models to add enum query scopes.
 */
trait HasEnumScopes
{
    /**
     * Scope a query to only include records where the enum attribute matches the given value.
     *
     * @param  Builder  $query
     * @param  string  $column
     * @param  BackedEnum|string|int  $value
     * @return Builder
     */
    public function scopeWhereEnum(Builder $query, string $column, BackedEnum|string|int $value): Builder
    {
        $enumValue = $value instanceof BackedEnum ? $value->value : $value;

        return $query->where($column, $enumValue);
    }

    /**
     * Scope a query to only include records where the enum attribute is in the given values.
     *
     * @param  Builder  $query
     * @param  string  $column
     * @param  array<BackedEnum|string|int>  $values
     * @return Builder
     */
    public function scopeWhereEnumIn(Builder $query, string $column, array $values): Builder
    {
        $enumValues = array_map(
            fn ($value) => $value instanceof BackedEnum ? $value->value : $value,
            $values
        );

        return $query->whereIn($column, $enumValues);
    }

    /**
     * Scope a query to only include records where the enum attribute is not in the given values.
     *
     * @param  Builder  $query
     * @param  string  $column
     * @param  array<BackedEnum|string|int>  $values
     * @return Builder
     */
    public function scopeWhereEnumNotIn(Builder $query, string $column, array $values): Builder
    {
        $enumValues = array_map(
            fn ($value) => $value instanceof BackedEnum ? $value->value : $value,
            $values
        );

        return $query->whereNotIn($column, $enumValues);
    }
}

