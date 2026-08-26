<?php

return [
    'emecef' => [
        'env' => env('EMECEF_ENV', 'sandbox'),
        'sandbox_url' => env('EMECEF_SANDBOX_URL', 'https://developper.impots.bj/sygmef-emcf/api'),
        'prod_url' => env('EMECEF_PROD_URL', 'https://sygmef.impots.bj/api'),
        'api_token' => env('EMECEF_API_TOKEN', ''),
        'nim' => env('EMECEF_NIM', ''),
    ],
];
