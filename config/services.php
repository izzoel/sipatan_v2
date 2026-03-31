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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | WAHA (WhatsApp HTTP API) Configuration
    |--------------------------------------------------------------------------
    |
    | WAHA is a self-hosted WhatsApp HTTP API service that allows sending
    | WhatsApp messages programmatically. Used for OTP verification.
    | Documentation: https://waha.devlike.pro/docs/overview/quick-start/
    |
    */
    'waha' => [
        'url' => env('WAHA_URL', 'http://localhost:3000'),
        'api_key' => env('WAHA_API_KEY'),
        'session' => env('WAHA_SESSION', 'default'),
    ],

    /*
    |--------------------------------------------------------------------------
    | OTP Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for OTP (One-Time Password) functionality.
    |
    */
    'otp' => [
        'expire_minutes' => (int) env('OTP_EXPIRE_MINUTES', 5),
        'daily_limit' => (int) env('OTP_DAILY_LIMIT', 5),
        'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),
        'static_default' => env('STATIC_OTP_DEFAULT', '9876'),

        // Show OTP in response when using static fallback (production emergency mode)
        // Set to true to show OTP in API response when WAHA is offline
        // Useful for emergency situations in production
        'show_otp_in_response' => env('OTP_SHOW_IN_RESPONSE', false),

        // Enable static OTP fallback in production
        // If false, API will return error when WAHA offline
        'enable_static_fallback' => env('OTP_ENABLE_STATIC_FALLBACK', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Configuration
    |--------------------------------------------------------------------------
    |
    | SMS Gateway configuration for fallback when WhatsApp is unavailable.
    | Supported providers: twilio, vonage, zenziva
    |
    */
    'sms' => [
        'provider' => env('SMS_PROVIDER', 'twilio'),
        'enabled' => env('SMS_ENABLED', false),

        // Twilio Configuration
        'twilio_account_sid' => env('TWILIO_ACCOUNT_SID'),
        'twilio_auth_token' => env('TWILIO_AUTH_TOKEN'),
        'twilio_from_number' => env('TWILIO_FROM_NUMBER'),

        // Vonage (Nexmo) Configuration
        'vonage_api_key' => env('VONAGE_API_KEY'),
        'vonage_api_secret' => env('VONAGE_API_SECRET'),
        'vonage_from_number' => env('VONAGE_FROM_NUMBER', 'BPBD'),

        // Zenziva Configuration (Indonesian SMS Gateway)
        'zenziva_user_key' => env('ZENZIVA_USER_KEY'),
        'zenziva_pass_key' => env('ZENZIVA_PASS_KEY'),
    ],

];
