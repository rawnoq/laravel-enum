<?php

namespace Rawnoq\Enum\Helpers;

use BackedEnum;
use UnitEnum;

/**
 * Helper functions for working with Enums.
 */
class EnumHelper
{
    /**
     * Get enum case by value or return default.
     *
     * @param  class-string<BackedEnum>  $enumClass
     * @param  string|int  $value
     * @param  BackedEnum|null  $default
     * @return BackedEnum|null
     */
    public static function fromValueOr(string $enumClass, string|int $value, ?BackedEnum $default = null): ?BackedEnum
    {
        if (! is_subclass_of($enumClass, BackedEnum::class)) {
            return $default;
        }

        return $enumClass::tryFrom($value) ?? $default;
    }

    /**
     * Check if a value is a valid enum case.
     *
     * @param  class-string<BackedEnum|UnitEnum>  $enumClass
     * @param  mixed  $value
     * @return bool
     */
    public static function isValid(string $enumClass, mixed $value): bool
    {
        if (is_subclass_of($enumClass, BackedEnum::class)) {
            return $enumClass::tryFrom($value) !== null;
        }

        foreach ($enumClass::cases() as $case) {
            if ($case->name === $value) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get enum values as a comma-separated string.
     *
     * @param  class-string<BackedEnum|UnitEnum>  $enumClass
     * @return string
     */
    public static function valuesAsString(string $enumClass): string
    {
        if (is_subclass_of($enumClass, BackedEnum::class)) {
            return implode(', ', $enumClass::values());
        }

        return implode(', ', $enumClass::names());
    }

    /**
     * Convert enum to array with custom formatter.
     *
     * @param  class-string<BackedEnum|UnitEnum>  $enumClass
     * @param  callable(BackedEnum|UnitEnum): mixed  $formatter
     * @return array<int, mixed>
     */
    public static function map(string $enumClass, callable $formatter): array
    {
        return array_map($formatter, $enumClass::cases());
    }
}

