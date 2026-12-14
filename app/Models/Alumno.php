<?php

namespace App\Models;

use App\Core\Auth;
use App\Core\Database as DB;

/** Tabla `alumnos`: datos personales y escolares. */
class Alumno
{
    public const CAMPOS = ['nombre', 'apellidoP', 'apellidoM', 'Sexo', 'telefono', 'edad', 'domicilio',
        'ciudad', 'cp', 'colonia', 'semestre', 'grupo', 'turno', 'especialidad'];

    /** Valida los datos personales capturados en el formulario. */
    public static function validar(array $d): array
    {
        return \App\Core\Validator::make($d, [
            'nombre' => 'required|max:60',
            'apellidoP' => 'required|max:60',
            'apellidoM' => 'required|max:60',
            'telefono' => 'required|digits:10',
            'edad' => 'required|in:edades',
            'Sexo' => 'required|in:sexos',
            'domicilio' => 'required|max:150',
            'ciudad' => 'required|max:80',
            'colonia' => 'required|max:80',
            'cp' => 'required|digits:5',
            'semestre' => 'required|in:semestres',
            'grupo' => 'required|in:grupos',
            'turno' => 'required|in:turnos',
            'especialidad' => 'required|in:especialidades',
        ], [
            'nombre' => 'El nombre', 'apellidoP' => 'El apellido paterno', 'apellidoM' => 'El apellido materno',
            'telefono' => 'El teléfono', 'edad' => 'La edad', 'Sexo' => 'El sexo', 'domicilio' => 'El domicilio',
            'ciudad' => 'La ciudad', 'colonia' => 'La colonia', 'cp' => 'El código postal', 'semestre' => 'El semestre',
            'grupo' => 'El grupo', 'turno' => 'El turno', 'especialidad' => 'La especialidad',
        ]);
    }

    public static function findByMatricula(string $matricula): ?array
    {
        return DB::fetch(
            'SELECT a.*, u.id AS id_usuario, u.correo, u.nombre AS nombre_usuario
               FROM alumnos a JOIN usuarios u ON u.id = a.id_alumno
              WHERE a.Matricula = ?',
            [$matricula]
        );
    }

    public static function findByUsuarioId(int $id): ?array
    {
        return DB::fetch(
            'SELECT a.*, u.correo FROM alumnos a JOIN usuarios u ON u.id = a.id_alumno WHERE a.id_alumno = ?',
            [$id]
        );
    }

    /** ¿El alumno ya capturó sus datos personales? */
    public static function datosCompletos(?array $alumno): bool
    {
        return $alumno && !empty($alumno['nombre']) && !empty($alumno['especialidad']);
    }

    /**
     * Crea la cuenta de un alumno con todos sus registros relacionados
     * (alumnos, practicas, servicios, StatusPP, StatusSS) dentro de una transacción.
     */
    public static function crearConCuenta(array $d): int
    {
        return DB::transaction(function () use ($d) {
            $id = Usuario::crear($d + ['id_tipo' => Auth::ALUMNO]);
            $m = $d['usuario'];
            DB::execute('INSERT INTO alumnos (id_alumno, Matricula) VALUES (?, ?)', [$id, $m]);
            DB::execute('INSERT INTO practicas (Matricula) VALUES (?)', [$m]);
            DB::execute('INSERT INTO servicios (Matricula) VALUES (?)', [$m]);
            DB::execute('INSERT INTO StatusPP (Matricula) VALUES (?)', [$m]);
            DB::execute('INSERT INTO StatusSS (Matricula) VALUES (?)', [$m]);
            return $id;
        });
    }

    public static function actualizar(string $matricula, array $d): void
    {
        $sets = implode(', ', array_map(fn ($c) => "`{$c}` = ?", self::CAMPOS));
        $values = array_map(fn ($c) => ($d[$c] ?? '') === '' ? null : $d[$c], self::CAMPOS);
        DB::execute("UPDATE alumnos SET {$sets} WHERE Matricula = ?", [...$values, $matricula]);
    }

    /** Alumnos con datos capturados. */
    public static function listar(): array
    {
        return DB::fetchAll(
            'SELECT Matricula, nombre, apellidoP, apellidoM, telefono, especialidad, semestre, grupo, turno
               FROM alumnos WHERE nombre IS NOT NULL ORDER BY Matricula DESC'
        );
    }
}
