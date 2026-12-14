<?php

namespace App\Core;

/** Cargador mínimo de archivos .env (sin dependencias externas). */
class Env
{
    public static function load(string $file): void
    {
        if (!is_file($file)) {
            return;
        }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = array_map('trim', explode('=', $line, 2));
            if (preg_match('/^"(.*)"$/s', $value, $m) || preg_match("/^'(.*)'$/s", $value, $m)) {
                $value = $m[1];
            }
            // Las variables ya definidas en el servidor tienen prioridad sobre el archivo .env
            if (getenv($key) !== false) {
                continue;
            }
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}
