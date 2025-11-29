<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enum Translation Namespace
    |--------------------------------------------------------------------------
    |
    | This option controls the default translation namespace for enum labels.
    | You can override this per enum by implementing the TranslatableEnum
    | interface and defining the translationNamespace() method.
    |
    */

    'translation_namespace' => 'enums',

    /*
    |--------------------------------------------------------------------------
    | Enum Translation Key Format
    |--------------------------------------------------------------------------
    |
    | This option controls the format of translation keys for enum cases.
    | Available formats:
    | - 'snake_case': enum_name.case_name (e.g., 'user_status.active')
    | - 'kebab_case': enum-name.case-name (e.g., 'user-status.active')
    | - 'camel_case': enumName.caseName (e.g., 'userStatus.active')
    |
    */

    'translation_key_format' => 'snake_case',

    /*
    |--------------------------------------------------------------------------
    | Default Enum Cast
    |--------------------------------------------------------------------------
    |
    | This option controls the default cast type for enum attributes in models.
    | Set to true to automatically cast enum-backed attributes.
    |
    */

    'auto_cast' => true,
];

