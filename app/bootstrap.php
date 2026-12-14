<?php

/**
 * Arranque de la aplicación: autoload, .env, zona horaria, manejo de errores y sesión.
 */

use App\Core\Env;
use App\Core\Session;

require dirname(__DIR__) . '/vendor/autoload.php';

Env::load(base_path('.env'));

date_default_timezone_set((string) config('app.timezone', 'America/Mexico_City'));
mb_internal_encoding('UTF-8');

$debug = (bool) config('app.debug');
error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', storage_path('logs/php-error.log'));

set_exception_handler(function (Throwable $e) use ($debug) {
    error_log(sprintf("[%s] %s in %s:%d\n%s", date('c'), $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString()));
    if (!headers_sent()) {
        http_response_code(500);
    }
    $mensaje = $e instanceof PDOException
        ? 'No fue posible conectarse a la base de datos. Revisa la configuración en el archivo .env.'
        : 'Ocurrió un error inesperado. Intenta de nuevo más tarde.';
    if ($debug) {
        echo '<pre style="padding:1rem;background:#fee;border:1px solid #f99;white-space:pre-wrap">' . e($e) . '</pre>';
        return;
    }
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => $mensaje], JSON_UNESCAPED_UNICODE);
        return;
    }
    echo \App\Core\View::render('errors/error', ['code' => 500, 'message' => $mensaje], 'layouts/auth');
});

if (PHP_SAPI !== 'cli') {
    Session::start();
}
