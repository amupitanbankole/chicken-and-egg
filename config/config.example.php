<?php
declare(strict_types=1);

return [
    'app_name' => getenv('APP_NAME') ?: 'Chicken and Egg',
    'base_url' => getenv('APP_URL') ?: '',
    'currency' => 'NGN',
    'whatsapp_number' => getenv('WHATSAPP_NUMBER') ?: '2348144004959',
    'database' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'name' => getenv('DB_NAME') ?: 'chicken_and_egg',
        'user' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
    'paystack_secret_key' => getenv('PAYSTACK_SECRET_KEY') ?: '',
];
