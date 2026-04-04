<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sync Configuration for Violet v6.0
    |--------------------------------------------------------------------------
    |
    | Local-First Architecture with Supabase Cloud Sync
    |
    */

    // Local SQLite Database Path
    'local_db_path' => env('LOCAL_DB_PATH', 'C:\Users\ET\Documents\BD - Violet v6.0\violet_database.sqlite'),

    // Supabase Configuration
    'supabase' => [
        'url' => env('SUPABASE_URL', ''),
        'key' => env('SUPABASE_ANON_KEY', ''),
        'service_key' => env('SUPABASE_SERVICE_KEY', ''),
    ],

    // Sync Settings
    'sync_interval' => env('SYNC_INTERVAL', 60), // seconds
    'ping_host' => env('PING_HOST', '8.8.8.8'),
    'ping_timeout' => 5,

    // Conflict Resolution: 'local_wins' | 'server_wins' | 'timestamp_wins'
    'conflict_strategy' => env('SYNC_CONFLICT_STRATEGY', 'timestamp_wins'),

    // Tables to sync
    'sync_tables' => [
        'productos_excel',
        'products',
        'categories',
        'orders',
        'order_items',
        'users',
    ],
];
