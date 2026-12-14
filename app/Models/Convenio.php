<?php

namespace App\Models;

use App\Core\Database as DB;

/** Tabla `convenios`. */
class Convenio
{
    public static function deEmpresa(int $idEmpresa): ?array
    {
        return DB::fetch('SELECT * FROM convenios WHERE id_empresa = ?', [$idEmpresa]);
    }

    public static function guardar(int $idEmpresa, array $d): void
    {
        DB::execute(
            'INSERT INTO convenios (id_empresa, fecha_inicio, fecha_termino, denominar) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE fecha_inicio = VALUES(fecha_inicio), fecha_termino = VALUES(fecha_termino), denominar = VALUES(denominar)',
            [$idEmpresa, $d['fecha_inicio'], $d['fecha_termino'], $d['denominar']]
        );
    }

    public static function eliminar(int $idEmpresa): void
    {
        DB::execute('DELETE FROM convenios WHERE id_empresa = ?', [$idEmpresa]);
    }

    public static function contar(): int
    {
        return (int) DB::value('SELECT COUNT(*) FROM convenios');
    }
}
