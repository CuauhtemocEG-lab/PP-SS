<?php

namespace App\Models;

use App\Core\Database as DB;

/** Consultas agregadas para el tablero y la página de estadísticas. */
class Estadistica
{
    public static function resumen(): array
    {
        return [
            'registrados' => Usuario::contarAlumnos(),
            'con_datos' => (int) DB::value('SELECT COUNT(*) FROM alumnos WHERE nombre IS NOT NULL'),
            'encuestados' => Encuesta::contar(),
            'empresas' => (int) DB::value('SELECT COUNT(*) FROM empresas'),
            'convenios' => Convenio::contar(),
            'practicas' => Programa::of('pp')->contarInscritos(),
            'servicio' => Programa::of('ss')->contarInscritos(),
        ];
    }

    public static function alumnosPor(string $campo): array
    {
        $campo = in_array($campo, ['turno', 'especialidad', 'Sexo', 'semestre'], true) ? $campo : 'turno';
        return DB::fetchAll("SELECT {$campo} AS etiqueta, COUNT(*) AS total FROM alumnos WHERE {$campo} IS NOT NULL GROUP BY {$campo} ORDER BY total DESC");
    }

    public static function conveniosPorSector(): array
    {
        return DB::fetchAll(
            'SELECT COALESCE(e.sector, "Sin sector") AS etiqueta, COUNT(*) AS total
               FROM empresas e INNER JOIN convenios c ON c.id_empresa = e.id_empresa
           GROUP BY e.sector ORDER BY total DESC'
        );
    }

    public static function programaPor(string $tipo, string $campo): array
    {
        $p = Programa::of($tipo);
        $expr = match ($campo) {
            'especialidad' => 'a.especialidad',
            'turno' => 'a.turno',
            'sector' => 'e.sector',
            default => throw new \InvalidArgumentException($campo),
        };
        return DB::fetchAll(
            "SELECT COALESCE({$expr}, 'Sin dato') AS etiqueta, COUNT(*) AS total
               FROM {$p->tabla} p
         INNER JOIN alumnos a ON a.Matricula = p.Matricula
         INNER JOIN empresas e ON e.id_empresa = p.id_convenio
           GROUP BY {$expr} ORDER BY total DESC"
        );
    }

    /** Estado de los informes: cuántos entregados / correctos por número. */
    public static function informes(string $tipo): array
    {
        $p = Programa::of($tipo);
        $out = [];
        foreach ($p->rangoInformes() as $n) {
            $row = DB::fetch(
                "SELECT SUM(p.informe_{$n} IS NOT NULL) AS entregados,
                        SUM(p.informe_{$n} IS NOT NULL AND s.statusInforme{$n} = 'Correcto') AS correctos
                   FROM {$p->tabla} p LEFT JOIN {$p->tablaStatus} s ON s.Matricula = p.Matricula
                  WHERE p.nombre_tutor IS NOT NULL"
            );
            $out[$n] = ['entregados' => (int) ($row['entregados'] ?? 0), 'correctos' => (int) ($row['correctos'] ?? 0)];
        }
        return $out;
    }
}
