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

    'emcf' => [
        'env' => env('EMECEF_ENV', 'sandbox'),
        'sandbox_url' => env('EMECEF_SANDBOX_URL', 'https://developper.impots.bj/sygmef-emcf/api'),
        'prod_url' => env('EMECEF_PROD_URL', 'https://sygmef.impots.bj/api'),
        'api_token' => env('EMECEF_API_TOKEN', ''),
        'nim' => env('EMECEF_NIM', ''),
        'ifu' => env('EMECEF_IFU', ''),
        'timeout' => env('EMECEF_TIMEOUT', 30),
    ],

];
