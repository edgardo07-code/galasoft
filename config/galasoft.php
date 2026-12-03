<?php

return [
    'demo_passwords' => [
        'administrador' => env('DEMO_ADMIN_PASSWORD'),
        'modista_sastre' => env('DEMO_STAFF_PASSWORD'),
        'cliente' => env('DEMO_CLIENT_PASSWORD'),
    ],
    'rental_cleanup_buffer_days' => 2,
    'shipping_fee_cop' => 35000,
];
