<?php

return [
    'host' => env('MAIL_HOST', ''),
    'port' => (int) env('MAIL_PORT', 465),
    // ssl (puerto 465) o tls (puerto 587)
    'encryption' => env('MAIL_ENCRYPTION', 'ssl'),
    'username' => env('MAIL_USERNAME', ''),
    'password' => env('MAIL_PASSWORD', ''),
    'from_address' => env('MAIL_FROM_ADDRESS', ''),
    'from_name' => env('MAIL_FROM_NAME', 'CBTis 134 · Vinculación'),
];
