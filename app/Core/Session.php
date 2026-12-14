<?php

namespace App\Core;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('cbtis_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => base_url() ?: '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();

        // Los datos "flash" viven solo durante la siguiente petición.
        $_SESSION['_flash_old'] = $_SESSION['_flash_new'] ?? [];
        $_SESSION['_flash_new'] = [];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $_SESSION['_flash_old'] ?? [])) {
            return $_SESSION['_flash_old'][$key];
        }
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /** Guarda un valor disponible solo en la siguiente petición. */
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash_new'][$key] = $value;
    }

    /** Mensajes flash de tipo success / danger / warning / info. */
    public static function messages(): array
    {
        $out = [];
        foreach (['success', 'danger', 'warning', 'info'] as $type) {
            if (!empty($_SESSION['_flash_old'][$type])) {
                $out[$type] = $_SESSION['_flash_old'][$type];
            }
        }
        return $out;
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
