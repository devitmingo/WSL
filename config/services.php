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

    'excise' => [
        'wsdl' => env('EXCISE_API_WSDL', 'http://164.100.150.78/excise/ExciseclAPI/WebService/Excise_TT_CL_WS.asmx?WSDL'),
        'endpoint' => str_replace('?WSDL', '', env('EXCISE_API_WSDL', 'http://164.100.150.78/excise/ExciseclAPI/WebService/Excise_TT_CL_WS.asmx?WSDL')),
        'plant_id' => (int) env('EXCISE_PLANT_ID', 7),
        'username' => env('EXCISE_USERNAME', 'SuppTest'),
        'password' => env('EXCISE_PASSWORD', 'Demo@123'),
        'financial_year' => env('EXCISE_FINANCIAL_YEAR', '2026-2027'),
    ],

];
