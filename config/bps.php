<?php

return [
    /*
    |--------------------------------------------------------------------------
    | BPS Web API Configuration
    |--------------------------------------------------------------------------
    | Konfigurasi untuk mengakses BPS Web API (webapi.bps.go.id)
    | API Key dan Base URL diambil dari file .env
    */

    'api_key'  => env('BPS_API_KEY', ''),
    'base_url' => env('BPS_BASE_URL', 'https://webapi.bps.go.id/v1/api'),
    'timeout'  => 30,
    'cache_ttl' => 3600, // 1 hour in seconds
];
