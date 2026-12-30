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

    'saspay' => [
        'standard_payment_link' => env('SASPAY_STANDARD_PAYMENT_LINK'),
    ],

    'support' => [
        'email' => env('SUPPORT_EMAIL', 'support@smartcouture.com'),
        'phone' => env('SUPPORT_PHONE', '+221 77 123 45 67'),
        'whatsapp' => env('SUPPORT_WHATSAPP', '221771234567'),
        'hours' => env('SUPPORT_HOURS', 'Lundi au vendredi, 9h — 18h'),
    ],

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

];
