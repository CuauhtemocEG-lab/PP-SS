<?php

namespace App\Core;

/** Motor de vistas en PHP plano con layouts. */
class View
{
    private static array $sections = [];
    private static array $stack = [];

    /** Inicia una sección (p. ej. 'scripts') que el layout imprimirá en su lugar. */
    public static function start(string $name): void
    {
        self::$stack[] = $name;
        ob_start();
    }

    public static function end(): void
    {
        $name = array_pop(self::$stack);
        self::$sections[$name] = (self::$sections[$name] ?? '') . ob_get_clean();
    }

    /** Valores que una vista comparte con el layout (p. ej. migas de pan). */
    private static array $shared = [];

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    public static function shared(string $key, mixed $default = null): mixed
    {
        return self::$shared[$key] ?? $default;
    }

    public static function section(string $name): string
    {
        return self::$sections[$name] ?? '';
    }

    public static function render(string $view, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $content = self::partial($view, $data);
        if ($layout === null) {
            return $content;
        }
        return self::partial($layout, array_merge($data, ['content' => $content]));
    }

    public static function partial(string $view, array $data = []): string
    {
        $file = base_path("app/Views/{$view}.php");
        if (!is_file($file)) {
            throw new \RuntimeException("Vista no encontrada: {$view}");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
