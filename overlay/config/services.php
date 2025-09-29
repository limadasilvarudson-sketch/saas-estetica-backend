<?php
return [
    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'price_pro' => env('STRIPE_PRICE_PRO','price_12345'),
    ],
    'whatsapp' => [
        'phone_id' => env('WHATSAPP_PHONE_ID'),
        'token' => env('WHATSAPP_TOKEN'),
    ],
];
