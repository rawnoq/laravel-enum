<?php

namespace Rawnoq\Enum\Facades;

use Illuminate\Support\Facades\Facade;
use Rawnoq\Enum\Helpers\EnumHelper;

/**
 * @method static mixed fromValueOr(string $enumClass, string|int $value, mixed $default = null)
 * @method static bool isValid(string $enumClass, mixed $value)
 * @method static string valuesAsString(string $enumClass)
 * @method static array map(string $enumClass, callable $formatter)
 *
 * @see \Rawnoq\Enum\Helpers\EnumHelper
 */
class Enum extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return 'enum.helper';
    }
}

