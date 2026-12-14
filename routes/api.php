<?php

/**
 * Rutas de la API JSON (prefijo /api). Las usan las tablas y formularios dinámicos del panel.
 */

use App\Controllers\Api\DisponibilidadController;
use App\Controllers\Api\TablaController;

/** @var \App\Core\Router $router */

$router->post('/api/disponibilidad', [DisponibilidadController::class, 'check']);
$router->get('/api/empresas/{id}', [TablaController::class, 'empresa'], ['auth']);

$admin = ['auth', 'admin'];
$vin = ['auth', 'vinculacion'];
$router->get('/api/usuarios', [TablaController::class, 'usuarios'], $admin);
$router->get('/api/alumnos', [TablaController::class, 'alumnos'], $admin);
$router->get('/api/empresas', [TablaController::class, 'empresas'], $vin);
$router->get('/api/convenios', [TablaController::class, 'convenios'], $vin);
$router->get('/api/practicas', [TablaController::class, 'programa'], $vin, ['programa' => 'pp']);
$router->get('/api/practicas/informes', [TablaController::class, 'informes'], $vin, ['programa' => 'pp']);
$router->get('/api/servicio', [TablaController::class, 'programa'], $admin, ['programa' => 'ss']);
$router->get('/api/servicio/informes', [TablaController::class, 'informes'], $admin, ['programa' => 'ss']);
