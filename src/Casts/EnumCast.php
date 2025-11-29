<?php

namespace Rawnoq\Enum\Casts;

use BackedEnum;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use ValueError;

/**
 * Cast enum values to and from database.
 *
 * @template T of BackedEnum
 */
class EnumCast implements CastsAttributes
{
    /**
     * Create a new cast class instance.
     *
     * @param  class-string<T>  $enumClass
     */
    public function __construct(
        protected string $enumClass
    ) {
    }

    /**
     * Transform the attribute from the underlying model values.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     * @return T|null
     */
    public function get($model, string $key, $value, array $attributes): ?BackedEnum
    {
        if ($value === null) {
            return null;
        }

        return $this->enumClass::tryFrom($value);
    }

    /**
     * Transform the attribute to its underlying model values.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  T|null  $value
     * @param  array<string, mixed>  $attributes
     * @return string|int|null
     */
    public function set($model, string $key, $value, array $attributes): string|int|null
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof $this->enumClass) {
            return $value->value;
        }

        if (is_string($value) || is_int($value)) {
            $enum = $this->enumClass::tryFrom($value);
            if ($enum !== null) {
                return $enum->value;
            }
        }

        throw new ValueError("Invalid enum value for {$key}: {$value}");
    }
}

