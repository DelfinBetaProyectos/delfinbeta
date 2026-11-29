<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    /*
    | Google Analytics 4: the measurement ID loads gtag.js on the public site; the property ID
    | and a service account (JSON key with read access to the property) feed the dashboard. An empty
    | GA4_CREDENTIALS falls back to the default key path.
    */

    /*
    | Google reCAPTCHA v3 on the home contact form. Empty keys turn it off. Scores go from 0 (bot) to
    | 1 (person); messages below the minimum score are rejected.
    */

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        'min_score' => env('RECAPTCHA_MIN_SCORE', 0.5),
    ],

    'google_analytics' => [
        'measurement_id' => env('GA4_MEASUREMENT_ID'),
        'property_id' => env('GA4_PROPERTY_ID'),
        'credentials' => env('GA4_CREDENTIALS') ?: storage_path('app/private/google-analytics.json'),
    ],

];
