<?php
declare(strict_types=1);

return [
    'app_name' => 'FarmFresh Chicken & Eggs',
    'base_url' => 'http://localhost/chicken-and-egg',
    'currency' => 'NGN',
    'whatsapp_number' => '2348000000000', // International format, digits only
    'database' => [
        'host' => '127.0.0.1',
        'name' => 'chicken_and_egg',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'paystack_secret_key' => getenv('PAYSTACK_SECRET_KEY') ?: '',
];
