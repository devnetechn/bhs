<?php

return [
    'provider' => env('SMS_PROVIDER', App\Services\Sms\MockSmsProvider::class),

    'semaphore' => [
        'api_key' => env('SEMAPHORE_API_KEY'),
        'sender_name' => env('SEMAPHORE_SENDER', 'BHC'),
    ],

    'webhook_secret' => env('SMS_WEBHOOK_SECRET', 'your-webhook-secret'),
];
