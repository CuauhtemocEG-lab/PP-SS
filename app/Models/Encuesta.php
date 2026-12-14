<?php

namespace App\Models;

use App\Core\Database as DB;

/** Tabla `encuesta`: encuesta de egresados. */
class Encuesta
{
    public const ACTIVIDADES = [
        'Estudios Universitarios o Superiores',
        'Trabajar',
        'Trabajar y Estudiar',
    ];

    /** pregunta18 … pregunta26 (escala 1 a 4). */
    public const SATISFACCION = [
        18 => 'el plan y programa de estudio',
        19 => 'el nivel académico de tus profesores',
        20 => 'la atención docente fuera del aula (tutorías, actividades extracurriculares, consultas, etcétera)',
        21 => 'los servicios administrativos del plantel',
        22 => 'el ambiente interno del plantel',
        23 => 'el ambiente externo que rodea al plantel (vigilancia, servicios públicos, ubicación, etcétera)',
        24 => 'el equipo con el que cuenta el plantel (audiovisual, cómputo, bibliográfico, etcétera)',
        25 => 'la infraestructura con la que cuenta el plantel (aulas, laboratorios, talleres, auditorios, instalaciones deportivas, etcétera)',
        26 => 'la vinculación del plantel con su entorno (instituciones de educación superior, investigación, sector productivo, gobierno y comunidad)',
    ];

    public const ESCALA = [4 => 'Mucho', 3 => 'Regular', 2 => 'Poco', 1 => 'Nada'];

    public const COLUMNAS = ['plantel', 'No_plantel', 'grupo', 'apellidoP', 'apellidoM', 'nombre', 'noControl',
        'genero', 'curp', 'carrera', 'turno', 'claveLada', 'fijo', 'fijo2', 'celular', 'correo', 'correo2',
        'pregunta17', 'pregunta18', 'pregunta19', 'pregunta20', 'pregunta21', 'pregunta22', 'pregunta23',
        'pregunta24', 'pregunta25', 'pregunta26', 'pregunta27', 'horaInicio'];

    public static function deAlumno(string $matricula): ?array
    {
        return DB::fetch('SELECT * FROM encuesta WHERE Matricula = ?', [$matricula]);
    }

    public static function crear(string $matricula, array $d): void
    {
        $cols = implode(', ', self::COLUMNAS);
        $marks = implode(', ', array_fill(0, count(self::COLUMNAS), '?'));
        DB::execute(
            "INSERT INTO encuesta (Matricula, {$cols}, horaFin) VALUES (?, {$marks}, NOW())",
            [$matricula, ...array_map(fn ($c) => ($d[$c] ?? '') === '' ? null : $d[$c], self::COLUMNAS)]
        );
    }

    public static function contar(): int
    {
        return (int) DB::value('SELECT COUNT(*) FROM encuesta');
    }

    public static function todas(?string $carrera = null): array
    {
        if ($carrera === null) {
            return DB::fetchAll('SELECT * FROM encuesta ORDER BY id_encuesta');
        }
        return DB::fetchAll('SELECT * FROM encuesta WHERE carrera = ? ORDER BY id_encuesta', [$carrera]);
    }

    /** Promedio por pregunta de satisfacción (para estadísticas). */
    public static function promedios(): array
    {
        $cols = implode(', ', array_map(fn ($n) => "ROUND(AVG(pregunta{$n}), 2) AS p{$n}", array_keys(self::SATISFACCION)));
        return DB::fetch("SELECT {$cols} FROM encuesta") ?? [];
    }

    public static function porActividad(): array
    {
        return DB::fetchAll('SELECT pregunta17 AS etiqueta, COUNT(*) AS total FROM encuesta GROUP BY pregunta17 ORDER BY total DESC');
    }
}
