<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CORS Configuration — ByteCamp
    |--------------------------------------------------------------------------
    | Konfigurasi ini mengizinkan aplikasi Flutter (Android Emulator / device)
    | mengakses REST API Laravel.
    |
    | - Android Emulator menggunakan 10.0.2.2 untuk mengakses localhost host
    | - Untuk device fisik, gunakan IP lokal komputer (misal: 192.168.x.x)
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
