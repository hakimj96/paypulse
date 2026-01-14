<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Region
    |--------------------------------------------------------------------------
    */
    'default' => env('PAYPULSE_DEFAULT_REGION', 'my'),

    /*
    |--------------------------------------------------------------------------
    | Available Monitoring Regions
    |--------------------------------------------------------------------------
    |
    | Each region represents a monitoring node location. The 'code' is used
    | internally, 'name' for display, and 'timezone' for local time display.
    |
    */
    'available' => [
        'my' => [
            'code' => 'my',
            'name' => 'Malaysia (Kuala Lumpur)',
            'flag' => '🇲🇾',
            'timezone' => 'Asia/Kuala_Lumpur',
            'enabled' => true,
            'description' => 'Primary monitoring from Malaysia',
        ],
        'sg' => [
            'code' => 'sg',
            'name' => 'Singapore',
            'flag' => '🇸🇬',
            'timezone' => 'Asia/Singapore',
            'enabled' => true,
            'description' => 'Secondary monitoring from Singapore',
        ],
        'hk' => [
            'code' => 'hk',
            'name' => 'Hong Kong',
            'flag' => '🇭🇰',
            'timezone' => 'Asia/Hong_Kong',
            'enabled' => false, // Enable in Phase 3
            'description' => 'Additional monitoring from Hong Kong',
        ],
        'jp' => [
            'code' => 'jp',
            'name' => 'Japan (Tokyo)',
            'flag' => '🇯🇵',
            'timezone' => 'Asia/Tokyo',
            'enabled' => false, // Future expansion
            'description' => 'Monitoring from Japan',
        ],
        'au' => [
            'code' => 'au',
            'name' => 'Australia (Sydney)',
            'flag' => '🇦🇺',
            'timezone' => 'Australia/Sydney',
            'enabled' => false, // Future expansion
            'description' => 'Monitoring from Australia',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Region Groups
    |--------------------------------------------------------------------------
    |
    | Group regions for easier selection in the UI.
    |
    */
    'groups' => [
        'asean' => [
            'name' => 'ASEAN',
            'regions' => ['my', 'sg'],
        ],
        'asia_pacific' => [
            'name' => 'Asia Pacific',
            'regions' => ['my', 'sg', 'hk', 'jp', 'au'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Plan Region Limits
    |--------------------------------------------------------------------------
    |
    | Maximum number of regions per plan (defined in plans table).
    | This is a fallback if not specified in the plan.
    |
    */
    'plan_defaults' => [
        'free' => 1,
        'starter' => 2,
        'pro' => 3,
        'business' => 5,
        'enterprise' => 10,
    ],

];
