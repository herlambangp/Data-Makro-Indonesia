<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URL'),
    ],

    'bps_sso' => [
        'auth_server_url' => 'https://sso.bps.go.id',
        'realm'           => 'pegawai-bps',
        'client_id'       => env('BPS_SSO_CLIENT_ID', ''),
        'client_secret'   => env('BPS_SSO_CLIENT_SECRET', ''),
        'redirect'        => env('BPS_SSO_REDIRECT_URL', 'http://localhost/data-makaro-indonesia/public/auth/bps/callback'),
    ],

    // BPS Industry API
    'bps_industry' => [
        'url' => env('BPS_INDUSTRY_ENDPOINT'),
        'key' => env('BPS_API_KEY'),
    ],

];
