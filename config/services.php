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

    'whatsapp' => [
        'enabled' => env('WA_NOTIFICATIONS_ENABLED', false),
        'url' => env('WA_API_URL'),
        'key' => env('WA_API_KEY', 'dhimas'),
    ],

    'perpus_webhook' => [
        'url' => env('PERPUS_WEBHOOK_URL'),
        'token' => env('PERPUS_WEBHOOK_TOKEN'),
        'timeout' => (int) env('PERPUS_WEBHOOK_TIMEOUT', 8),
    ],

    'neo_feeder' => [
        'url' => env('NEO_FEEDER_URL', 'http://121.101.130.140:3003/ws/live2.php'),
        'username' => env('NEO_FEEDER_USERNAME'),
        'password' => env('NEO_FEEDER_PASSWORD'),
        'allow_insecure_http' => (bool) env('NEO_FEEDER_ALLOW_INSECURE_HTTP', false),
        'timeout' => (int) env('NEO_FEEDER_TIMEOUT', 60),
        'page_size' => (int) env('NEO_FEEDER_PAGE_SIZE', 500),
        'active_status_values' => array_map(
            static fn (string $value): string => strtoupper(trim($value)),
            explode(',', env('NEO_FEEDER_ACTIVE_STATUS_VALUES', 'AKTIF,ACTIVE,A'))
        ),
        'student_initial_password' => env('NEO_FEEDER_STUDENT_INITIAL_PASSWORD', 'mahasiswa123'),
        'lecturer_initial_password' => env('NEO_FEEDER_LECTURER_INITIAL_PASSWORD', 'dosen123'),
    ],

];
