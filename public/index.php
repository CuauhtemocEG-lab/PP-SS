<?php

/**
 * Front controller: TODAS las peticiones entran por aquí.
 */

use App\Core\Request;
use App\Core\Router;

// Servidor embebido de PHP (php -S): servir archivos estáticos directamente.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';

$router = new Router();
require base_path('routes/web.php');
require base_path('routes/api.php');

$router->dispatch(new Request());
