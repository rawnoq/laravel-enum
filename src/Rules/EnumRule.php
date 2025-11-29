<?php

namespace Rawnoq\Enum\Rules;

use BackedEnum;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use UnitEnum;

/**
 * Validation rule for enum values.
 */
class EnumRule implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @param  class-string<BackedEnum|UnitEnum>  $enumClass
     */
    public function __construct(
        protected string $enumClass
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  Closure(string, ?string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_subclass_of($this->enumClass, BackedEnum::class)) {
            // For UnitEnum, check by name
            $isValid = false;
            foreach ($this->enumClass::cases() as $case) {
                if ($case->name === $value) {
                    $isValid = true;
                    break;
                }
            }

            if (! $isValid) {
                $fail('The :attribute must be a valid enum case.');
            }

            return;
        }

        // For BackedEnum, check by value
        $enum = $this->enumClass::tryFrom($value);

        if ($enum === null) {
            $values = implode(', ', $this->enumClass::values());
            $fail("The :attribute must be one of: {$values}.");
        }
    }
}

