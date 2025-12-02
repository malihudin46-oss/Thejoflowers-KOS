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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Midtrans Payment Gateway
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
        'environment' => env('MIDTRANS_ENVIRONMENT', 'sandbox'), // sandbox or production
        'notification_url' => env('APP_URL') . '/midtrans/notification',
        'finish_redirect_url' => env('APP_URL') . '/payment/success',
        'error_redirect_url' => env('APP_URL') . '/payment/failed',
        'pending_redirect_url' => env('APP_URL') . '/payment/pending',
    ],

    // RajaOngkir Shipping API
    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY'),
        'account_type' => env('RAJAONGKIR_ACCOUNT_TYPE', 'starter'), // starter, basic, pro
        'origin_city' => env('RAJAONGKIR_ORIGIN_CITY'), // Default origin city ID
        'origin_subdistrict' => env('RAJAONGKIR_ORIGIN_SUBDISTRICT'), // For pro account
        'weight' => [
            'default' => 1000, // 1kg in grams
            'minimum' => 1, // 1 gram
            'maximum' => 30000, // 30kg per package
        ],
        'couriers' => [
            'domestic' => ['jne', 'tiki', 'pos', 'wahana', 'jnt', 'sicepat', 'anteraja'],
            'international' => ['pos', 'tiki', 'jne'],
        ],
    ],

    // Google Services
    'google' => [
        'maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
        'recaptcha_site_key' => env('GOOGLE_RECAPTCHA_SITE_KEY'),
        'recaptcha_secret_key' => env('GOOGLE_RECAPTCHA_SECRET_KEY'),
    ],

];
