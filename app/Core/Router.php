<?php

namespace App\Core;

/**
 * Enrutador sencillo: asocia método + ruta a un controlador y aplica middleware.
 *
 * Middleware disponibles:
 *   guest        solo usuarios sin sesión
 *   auth         cualquier usuario con sesión
 *   alumno       solo alumnos
 *   admin        administradores (Vinculación y Servicio Social)
 *   vinculacion  solo administradores de Vinculación
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array $action, array $middleware = [], array $defaults = []): void
    {
        $this->add('GET', $path, $action, $middleware, $defaults);
    }

    public function post(string $path, array $action, array $middleware = [], array $defaults = []): void
    {
        $this->add('POST', $path, $action, $middleware, $defaults);
    }

    public function add(string $method, string $path, array $action, array $middleware, array $defaults): void
    {
        $pattern = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', rtrim($path, '/') ?: '/') . '$#';
        $this->routes[] = compact('method', 'path', 'pattern', 'action', 'middleware', 'defaults');
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }
            $pathMatched = true;
            if ($route['method'] !== $method) {
                continue;
            }

            if ($method === 'POST' && !Csrf::verify($_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
                $this->abort(419, 'La sesión expiró. Recarga la página e intenta de nuevo.', $request);
            }
            foreach ($route['middleware'] as $mw) {
                $this->runMiddleware($mw, $request);
            }

            $params = array_merge($route['defaults'], array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            [$class, $methodName] = $route['action'];
            $controller = new $class($request);
            $controller->{$methodName}(...array_values($this->bindParams($class, $methodName, $params)));
            return;
        }

        $this->abort($pathMatched ? 405 : 404, $pathMatched ? 'Método no permitido.' : 'La página que buscas no existe.', $request);
    }

    /** Ordena los parámetros de la ruta según la firma del método del controlador. */
    private function bindParams(string $class, string $method, array $params): array
    {
        $ordered = [];
        foreach ((new \ReflectionMethod($class, $method))->getParameters() as $p) {
            if (array_key_exists($p->getName(), $params)) {
                $ordered[] = $params[$p->getName()];
            } elseif ($p->isDefaultValueAvailable()) {
                $ordered[] = $p->getDefaultValue();
            }
        }
        return $ordered;
    }

    private function runMiddleware(string $name, Request $request): void
    {
        switch ($name) {
            case 'guest':
                if (Auth::check()) {
                    redirect('/');
                }
                break;
            case 'auth':
                if (!Auth::check()) {
                    if ($request->isAjax()) {
                        $this->abort(401, 'Tu sesión terminó, vuelve a iniciar sesión.', $request);
                    }
                    flash('warning', 'Inicia sesión para continuar.');
                    redirect('/login');
                }
                break;
            case 'alumno':
                if (!Auth::isAlumno()) {
                    $this->abort(403, 'Esta sección es solo para alumnos.', $request);
                }
                break;
            case 'admin':
                if (!Auth::isAdmin()) {
                    $this->abort(403, 'No tienes permiso para ver esta sección.', $request);
                }
                break;
            case 'vinculacion':
                if (!Auth::is(Auth::ADMIN)) {
                    $this->abort(403, 'Esta sección es exclusiva del Departamento de Vinculación.', $request);
                }
                break;
            default:
                throw new \RuntimeException("Middleware desconocido: {$name}");
        }
    }

    public function abort(int $code, string $message, Request $request): never
    {
        http_response_code($code);
        if ($request->isAjax()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
            exit;
        }
        echo View::render('errors/error', ['code' => $code, 'message' => $message], Auth::check() ? 'layouts/app' : 'layouts/auth');
        exit;
    }
}
