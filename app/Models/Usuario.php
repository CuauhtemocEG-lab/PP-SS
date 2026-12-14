<?php

namespace App\Models;

use App\Core\Auth;
use App\Core\Database as DB;

/** Tabla `usuarios`: cuentas de acceso. */
class Usuario
{
    public static function find(int $id): ?array
    {
        return DB::fetch('SELECT * FROM usuarios WHERE id = ?', [$id]);
    }

    public static function findByUsuario(string $usuario): ?array
    {
        return DB::fetch('SELECT * FROM usuarios WHERE usuario = ?', [$usuario]);
    }

    public static function findByCorreo(string $correo): ?array
    {
        return DB::fetch('SELECT * FROM usuarios WHERE correo = ?', [$correo]);
    }

    public static function existeUsuario(string $usuario, ?int $exceptoId = null): bool
    {
        return (bool) DB::value('SELECT COUNT(*) FROM usuarios WHERE usuario = ? AND id <> ?', [$usuario, $exceptoId ?? 0]);
    }

    public static function existeCorreo(string $correo, ?int $exceptoId = null): bool
    {
        return (bool) DB::value('SELECT COUNT(*) FROM usuarios WHERE correo = ? AND id <> ?', [$correo, $exceptoId ?? 0]);
    }

    public static function crear(array $d): int
    {
        DB::execute(
            'INSERT INTO usuarios (usuario, password, nombre, correo, activacion, token, id_tipo) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$d['usuario'], password_hash($d['password'], PASSWORD_DEFAULT), $d['nombre'], $d['correo'],
                (int) ($d['activacion'] ?? 0), $d['token'] ?? null, (int) $d['id_tipo']]
        );
        return DB::lastInsertId();
    }

    /** Crea un administrador (Vinculación o Servicio Social), ya activado. */
    public static function crearAdmin(string $nombre, string $correo, string $password, int $tipo): int
    {
        $usuario = 'adm' . bin2hex(random_bytes(4));
        return self::crear(compact('usuario', 'nombre', 'correo', 'password') + ['activacion' => 1, 'id_tipo' => $tipo]);
    }

    /** Actualiza la cuenta; si cambia el No. de control se propaga a `alumnos` (y en cascada al resto). */
    public static function actualizar(int $id, array $d): void
    {
        DB::transaction(function () use ($id, $d) {
            $actual = self::find($id);
            DB::execute(
                'UPDATE usuarios SET usuario = ?, nombre = ?, correo = ?, activacion = ? WHERE id = ?',
                [$d['usuario'], $d['nombre'], $d['correo'], (int) $d['activacion'], $id]
            );
            if ($actual && (int) $actual['id_tipo'] === Auth::ALUMNO && $actual['usuario'] !== $d['usuario']) {
                DB::execute('UPDATE alumnos SET Matricula = ? WHERE id_alumno = ?', [$d['usuario'], $id]);
            }
        });
    }

    public static function eliminar(int $id): void
    {
        DB::execute('DELETE FROM usuarios WHERE id = ?', [$id]);
    }

    public static function registrarSesion(int $id): void
    {
        DB::execute("UPDATE usuarios SET last_session = NOW(), token_password = NULL, password_request = 0 WHERE id = ?", [$id]);
    }

    public static function verificarPassword(array $usuario, string $password): bool
    {
        return password_verify($password, $usuario['password']);
    }

    public static function cambiarPassword(int $id, string $password): void
    {
        DB::execute(
            'UPDATE usuarios SET password = ?, token_password = NULL, password_request = 0 WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), $id]
        );
    }

    /** Activa la cuenta con el token enviado por correo. Devuelve un mensaje para el usuario y si tuvo éxito. */
    public static function activar(int $id, string $token): array
    {
        $u = DB::fetch('SELECT activacion FROM usuarios WHERE id = ? AND token = ?', [$id, $token]);
        if (!$u) {
            return [false, 'El enlace de activación no es válido.'];
        }
        if ((int) $u['activacion'] === 1) {
            return [true, 'Tu cuenta ya estaba activada. Ya puedes iniciar sesión.'];
        }
        DB::execute('UPDATE usuarios SET activacion = 1 WHERE id = ?', [$id]);
        return [true, '¡Tu cuenta ha sido activada! Ya puedes iniciar sesión.'];
    }

    public static function generarTokenPassword(int $id): string
    {
        $token = bin2hex(random_bytes(24));
        DB::execute('UPDATE usuarios SET token_password = ?, password_request = 1 WHERE id = ?', [$token, $id]);
        return $token;
    }

    public static function tokenPasswordValido(int $id, string $token): bool
    {
        return (bool) DB::value(
            'SELECT COUNT(*) FROM usuarios WHERE id = ? AND token_password = ? AND password_request = 1 AND activacion = 1',
            [$id, $token]
        );
    }

    /** Cuentas de alumnos (para la tabla de usuarios). */
    public static function alumnos(): array
    {
        return DB::fetchAll(
            'SELECT u.id, u.usuario, u.nombre, u.correo, u.last_session, u.activacion,
                    (e.id_encuesta IS NOT NULL) AS encuesta
               FROM usuarios u
          LEFT JOIN encuesta e ON e.Matricula = u.usuario
              WHERE u.id_tipo = ?
           ORDER BY u.usuario DESC',
            [Auth::ALUMNO]
        );
    }

    public static function contarAlumnos(): int
    {
        return (int) DB::value('SELECT COUNT(*) FROM usuarios WHERE id_tipo = ?', [Auth::ALUMNO]);
    }

    /** Alumnos que no han contestado la encuesta de egresados. */
    public static function sinEncuesta(): array
    {
        return DB::fetchAll(
            'SELECT u.* FROM usuarios u
          LEFT JOIN encuesta e ON e.Matricula = u.usuario
              WHERE e.Matricula IS NULL AND u.id_tipo = ?
           ORDER BY u.usuario',
            [Auth::ALUMNO]
        );
    }
}
