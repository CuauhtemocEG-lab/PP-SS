<?php

namespace App\Core;

use App\Models\Usuario;

/** Sesión del usuario autenticado y roles. */
class Auth
{
    public const ADMIN = 1;          // Departamento de Vinculación (acceso total)
    public const ALUMNO = 2;
    public const ADMIN_SS = 3;       // Administrador de Servicio Social

    private static ?array $user = null;

    public static function login(array $usuario): void
    {
        Session::regenerate();
        Session::put('id_usuario', (int) $usuario['id']);
        Session::put('tipo_usuario', (int) $usuario['id_tipo']);
        Usuario::registrarSesion((int) $usuario['id']);
        self::$user = null;
    }

    public static function logout(): void
    {
        Session::destroy();
        self::$user = null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['id_usuario']) ? (int) $_SESSION['id_usuario'] : null;
    }

    public static function user(): ?array
    {
        if (self::$user === null && self::id()) {
            self::$user = Usuario::find(self::id());
            if (!self::$user) {
                Session::forget('id_usuario');
            }
        }
        return self::$user;
    }

    public static function tipo(): ?int
    {
        $u = self::user();
        return $u ? (int) $u['id_tipo'] : null;
    }

    public static function is(int ...$tipos): bool
    {
        return in_array(self::tipo(), $tipos, true);
    }

    public static function isAlumno(): bool
    {
        return self::is(self::ALUMNO);
    }

    public static function isAdmin(): bool
    {
        return self::is(self::ADMIN, self::ADMIN_SS);
    }

    public static function nombreRol(?int $tipo = null): string
    {
        return match ($tipo ?? self::tipo()) {
            self::ADMIN => 'Vinculación',
            self::ADMIN_SS => 'Servicio Social',
            self::ALUMNO => 'Alumno',
            default => 'Invitado',
        };
    }
}
