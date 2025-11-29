<?php

namespace Rawnoq\Enum\Concerns;

use BackedEnum;
use Illuminate\Support\Str;

/**
 * Trait providing translation support for Enums.
 */
trait HasEnumTranslation
{
    /**
     * Get the translation namespace for this enum.
     *
     * @return string
     */
    public static function translationNamespace(): string
    {
        return config('enum.translation_namespace', 'enums');
    }

    /**
     * Get the translation key format.
     *
     * @return string
     */
    public static function translationKeyFormat(): string
    {
        return config('enum.translation_key_format', 'snake_case');
    }

    /**
     * Get the translation key for a specific enum case.
     *
     * @param  BackedEnum|string  $case
     * @return string
     */
    public static function translationKey(BackedEnum|string $case): string
    {
        $caseName = $case instanceof BackedEnum ? $case->name : $case;
        $enumName = class_basename(static::class);
        $namespace = static::translationNamespace();
        $format = static::translationKeyFormat();

        $enumKey = match ($format) {
            'kebab_case' => Str::kebab($enumName),
            'camel_case' => Str::camel($enumName),
            default => Str::snake($enumName),
        };

        $caseKey = match ($format) {
            'kebab_case' => Str::kebab($caseName),
            'camel_case' => Str::camel($caseName),
            default => Str::snake($caseName),
        };

        return "{$namespace}.{$enumKey}.{$caseKey}";
    }

    /**
     * Get the translated label for this enum case.
     *
     * @return string
     */
    public function label(): string
    {
        $key = static::translationKey($this);

        return __($key, [], app()->getLocale());
    }

    /**
     * Get the translated label for this enum case in a specific locale.
     *
     * @param  string  $locale
     * @return string
     */
    public function labelFor(string $locale): string
    {
        $key = static::translationKey($this);

        return __($key, [], $locale);
    }

    /**
     * Get all enum cases with their translated labels.
     *
     * @return array<string|int, string>
     */
    public static function labels(): array
    {
        $result = [];

        foreach (static::cases() as $case) {
            $key = $case instanceof BackedEnum ? $case->value : $case->name;
            $result[$key] = $case->label();
        }

        return $result;
    }

    /**
     * Get all enum cases with their translated labels for a specific locale.
     *
     * @param  string  $locale
     * @return array<string|int, string>
     */
    public static function labelsFor(string $locale): array
    {
        $result = [];

        foreach (static::cases() as $case) {
            $key = $case instanceof BackedEnum ? $case->value : $case->name;
            $result[$key] = $case->labelFor($locale);
        }

        return $result;
    }

    /**
     * Get enum cases as options array with translated labels.
     *
     * @return array<string|int, string>
     */
    public static function options(): array
    {
        return static::labels();
    }
}

