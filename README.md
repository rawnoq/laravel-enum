# Rawnoq Laravel Enum

[![Latest Version](https://img.shields.io/github/v/release/rawnoq/laravel-enum?style=flat-square)](https://github.com/rawnoq/laravel-enum/releases)
[![License](https://img.shields.io/github/license/rawnoq/laravel-enum?style=flat-square)](LICENSE)
[![PHP Version](https://img.shields.io/packagist/php-v/rawnoq/laravel-enum?style=flat-square)](https://packagist.org/packages/rawnoq/laravel-enum)

A comprehensive Laravel package for working with PHP Enums, providing casting, validation, translation, query scopes, and more.

## Features

- ✅ **Enum Helpers**: Useful methods for working with enums (`values()`, `names()`, `random()`, `fromValue()`, etc.)
- ✅ **Eloquent Casting**: Automatic enum casting in Eloquent models
- ✅ **Validation Rules**: Built-in validation rules for enum values
- ✅ **Translation Support**: Easy translation of enum labels
- ✅ **Query Scopes**: Helper scopes for filtering by enum values
- ✅ **Type Safety**: Full type safety with PHP 8.2+ backed enums

## Installation

```bash
composer require rawnoq/laravel-enum
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=enum-config
```

## Usage

### Basic Enum with Helpers

```php
use Rawnoq\Enum\Concerns\HasEnumHelpers;

enum UserStatus: string
{
    use HasEnumHelpers;

    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}

// Get all values
UserStatus::values(); // ['active', 'inactive', 'pending']

// Get random case
UserStatus::random(); // UserStatus::Active (random)

// Get by value
UserStatus::fromValue('active'); // UserStatus::Active

// Check if value exists
UserStatus::hasValue('active'); // true

// Get as array
UserStatus::toArray(); // ['active' => 'Active', 'inactive' => 'Inactive', ...]
```

### Eloquent Model Casting

```php
use Rawnoq\Enum\Casts\EnumCast;

class User extends Model
{
    protected $casts = [
        'status' => EnumCast::class.':'.UserStatus::class,
    ];
}

// Usage
$user = User::find(1);
$user->status; // UserStatus::Active (enum instance)
$user->status = UserStatus::Inactive; // Automatically casts to 'inactive'
```

### Validation

```php
use Rawnoq\Enum\Rules\EnumRule;

$request->validate([
    'status' => ['required', new EnumRule(UserStatus::class)],
]);
```

### Translation Support

```php
use Rawnoq\Enum\Concerns\HasEnumTranslation;

enum UserStatus: string
{
    use HasEnumTranslation;

    case Active = 'active';
    case Inactive = 'inactive';
}

// In your language file (lang/en/enums.php):
return [
    'user_status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],
];

// Usage
UserStatus::Active->label(); // 'Active'
UserStatus::labels(); // ['active' => 'Active', 'inactive' => 'Inactive']
```

### Query Scopes

```php
use Rawnoq\Enum\Concerns\HasEnumScopes;

class User extends Model
{
    use HasEnumScopes;
}

// Usage
User::whereEnum('status', UserStatus::Active)->get();
User::whereEnumIn('status', [UserStatus::Active, UserStatus::Pending])->get();
User::whereEnumNotIn('status', [UserStatus::Inactive])->get();
```

### Helper Facade

```php
use Rawnoq\Enum\Facades\Enum;

Enum::isValid(UserStatus::class, 'active'); // true
Enum::fromValueOr(UserStatus::class, 'active', UserStatus::Pending); // UserStatus::Active
Enum::valuesAsString(UserStatus::class); // 'active, inactive, pending'
```

## Advanced Usage

### Combining Multiple Traits

```php
use Rawnoq\Enum\Concerns\HasEnumHelpers;
use Rawnoq\Enum\Concerns\HasEnumTranslation;

enum UserStatus: string
{
    use HasEnumHelpers, HasEnumTranslation;

    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
```

### Custom Translation Namespace

```php
enum UserStatus: string
{
    use HasEnumTranslation;

    case Active = 'active';

    public static function translationNamespace(): string
    {
        return 'custom.namespace';
    }
}
```

### Filtering and Mapping

```php
// Filter enum cases
$activeCases = UserStatus::filter(fn($case) => $case->value !== 'inactive');

// Map enum cases
$labels = UserStatus::map(fn($case) => $case->label());
```

## API Reference

### HasEnumHelpers Methods

- `values()` - Get all enum values
- `names()` - Get all enum names
- `fromValue($value)` - Get enum by value (nullable)
- `fromValueOrFail($value)` - Get enum by value (throws exception)
- `random()` - Get random enum case
- `toArray()` - Convert to associative array
- `options()` - Get options for select/dropdown
- `hasValue($value)` - Check if value exists
- `hasName($name)` - Check if name exists
- `first()` - Get first enum case
- `last()` - Get last enum case
- `filter($callback)` - Filter enum cases
- `map($callback)` - Map enum cases

### HasEnumTranslation Methods

- `label()` - Get translated label for current case
- `labelFor($locale)` - Get translated label for specific locale
- `labels()` - Get all translated labels
- `labelsFor($locale)` - Get all translated labels for locale
- `translationKey($case)` - Get translation key for case
- `translationNamespace()` - Get translation namespace
- `translationKeyFormat()` - Get translation key format

### HasEnumScopes Methods (for Models)

- `whereEnum($column, $value)` - Filter by enum value
- `whereEnumIn($column, $values)` - Filter by multiple enum values
- `whereEnumNotIn($column, $values)` - Exclude enum values

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

MIT

