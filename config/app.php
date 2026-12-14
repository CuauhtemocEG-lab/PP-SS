<?php

return [
    'name' => env('APP_NAME', 'CBTis 134 · Vinculación'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    // URL pública completa, p. ej. https://residencia-cb2020.com  (se usa en los enlaces de los correos) .env: APP_URL
    'url' => env('APP_URL', ''),
    'timezone' => env('APP_TIMEZONE', 'America/Mexico_City'),
    // Límite de cuentas de alumnos que se pueden registrar (0 = sin límite)
    'max_registros' => (int) env('MAX_REGISTROS', 800),
    // Tamaño máximo de archivos subidos, en MB
    'max_upload_mb' => (int) env('MAX_UPLOAD_MB', 2),
    'plantel' => [
        'nombre' => 'Centro de Bachillerato Tecnológico Industrial y de Servicios No. 134',
        'corto' => 'CBTis 134',
        'lema' => 'Porque el prestigio se gana con esfuerzo, CBTis 134',
        'direccion' => 'Carretera Nacional México-Acapulco, Km 275.5, Col. Salubridad, Chilpancingo, Gro., C.P. 39096',
        'telefonos' => '747 472 3464 · 747 472 6631',
        'correo' => 'cbtis134.dir@uemstis.sems.gob.mx',
    ],
];
