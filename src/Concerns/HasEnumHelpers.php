<?php

namespace Rawnoq\Enum\Concerns;

use BackedEnum;
use UnitEnum;

/**
 * Trait providing helpful methods for working with Enums.
 *
 * @template T of BackedEnum|UnitEnum
 */
trait HasEnumHelpers
{
    /**
     * Get all enum case values.
     *
     * @return list<string|int>
     */
    public static function values(): array
    {
        return array_map(
            static fn (self $case) => $case instanceof BackedEnum ? $case->value : $case->name,
            self::cases()
        );
    }

    /**
     * Get all enum case names.
     *
     * @return list<string>
     */
    public static function names(): array
    {
        return array_map(
            static fn (self $case) => $case->name,
            self::cases()
        );
    }

    /**
     * Get enum case by value.
     *
     * @param  string|int  $value
     * @return static|null
     */
    public static function fromValue(string|int $value): ?static
    {
        if (! is_subclass_of(static::class, BackedEnum::class)) {
            return null;
        }

        return static::tryFrom($value);
    }

    /**
     * Get enum case by value or throw exception.
     *
     * @param  string|int  $value
     * @return static
     *
     * @throws \ValueError
     */
    public static function fromValueOrFail(string|int $value): static
    {
        if (! is_subclass_of(static::class, BackedEnum::class)) {
            throw new \ValueError("Enum {$value} is not a backed enum");
        }

        return static::from($value);
    }

    /**
     * Get a random enum case.
     *
     * @return static
     */
    public static function random(): static
    {
        $cases = self::cases();

        return $cases[array_rand($cases)];
    }

    /**
     * Get enum cases as an associative array [value => name].
     *
     * @return array<string|int, string>
     */
    public static function toArray(): array
    {
        $result = [];

        foreach (self::cases() as $case) {
            $key = $case instanceof BackedEnum ? $case->value : $case->name;
            $result[$key] = $case->name;
        }

        return $result;
    }

    /**
     * Get enum cases as options array for select/dropdown.
     *
     * @return array<string|int, string>
     */
    public static function options(): array
    {
        return self::toArray();
    }

    /**
     * Check if the enum has a specific case by value.
     *
     * @param  string|int  $value
     * @return bool
     */
    public static function hasValue(string|int $value): bool
    {
        if (! is_subclass_of(static::class, BackedEnum::class)) {
            return false;
        }

        return static::tryFrom($value) !== null;
    }

    /**
     * Check if the enum has a specific case by name.
     *
     * @param  string  $name
     * @return bool
     */
    public static function hasName(string $name): bool
    {
        foreach (self::cases() as $case) {
            if ($case->name === $name) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the first enum case.
     *
     * @return static|null
     */
    public static function first(): ?static
    {
        $cases = self::cases();

        return $cases[0] ?? null;
    }

    /**
     * Get the last enum case.
     *
     * @return static|null
     */
    public static function last(): ?static
    {
        $cases = self::cases();

        return end($cases) ?: null;
    }

    /**
     * Filter enum cases by a callback.
     *
     * @param  callable(static): bool  $callback
     * @return array<int, static>
     */
    public static function filter(callable $callback): array
    {
        return array_filter(self::cases(), $callback);
    }

    /**
     * Map enum cases using a callback.
     *
     * @param  callable(static): mixed  $callback
     * @return array<int, mixed>
     */
    public static function map(callable $callback): array
    {
        return array_map($callback, self::cases());
    }
}

