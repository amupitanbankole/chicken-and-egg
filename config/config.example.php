<?php
declare(strict_types=1);

return [
    'app_name' => 'Chicken and Egg',
    'base_url' => 'http://localhost/chicken-and-egg',
    'currency' => 'NGN',
    'whatsapp_number' => '2348144004959', // International format, digits only
    'database' => [
        'host' => '127.0.0.1',
        'name' => 'chicken_and_egg',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'paystack_secret_key' => getenv('PAYSTACK_SECRET_KEY') ?: '',
];
