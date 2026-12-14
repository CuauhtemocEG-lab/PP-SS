<?php

namespace App\Models;

use App\Core\Database as DB;

/** Tabla `empresas`. */
class Empresa
{
    public const CAMPOS = ['grado', 'nombre_encargado', 'cargo', 'oficio', 'fecha', 'nombre_empresa', 'correo',
        'rfc', 'telefono', 'tipo_org', 'giro_org', 'tamanio_org', 'sector', 'web', 'domicilio', 'ciudad', 'colonia', 'cp'];

    /** Valida el formulario completo de empresa. */
    public static function validar(array $d): array
    {
        return \App\Core\Validator::make($d, [
            'nombre_empresa' => 'required|max:200',
            'grado' => 'required|in:grados',
            'nombre_encargado' => 'required|max:120',
            'cargo' => 'required|max:80',
            'oficio' => 'required|max:60',
            'fecha' => 'required|date',
            'correo' => 'required|email|max:120',
            'rfc' => 'required|regex:/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/iu',
            'telefono' => 'required|digits:10',
            'tipo_org' => 'required|in:tipos_org',
            'giro_org' => 'required|in:giros_org',
            'tamanio_org' => 'required|in:tamanios_org',
            'sector' => 'required|in:sectores',
            'web' => 'max:150',
            'domicilio' => 'required|max:150',
            'ciudad' => 'required|max:80',
            'colonia' => 'required|max:80',
            'cp' => 'required|digits:5',
        ], [
            'nombre_empresa' => 'El nombre de la empresa', 'grado' => 'El grado académico', 'nombre_encargado' => 'El nombre del titular',
            'cargo' => 'El cargo', 'oficio' => 'El número de oficio', 'fecha' => 'La fecha del oficio', 'correo' => 'El correo',
            'rfc' => 'El RFC', 'telefono' => 'El teléfono', 'tipo_org' => 'El tipo de organización', 'giro_org' => 'El giro',
            'tamanio_org' => 'El tamaño', 'sector' => 'El sector', 'web' => 'La página web', 'domicilio' => 'El domicilio',
            'ciudad' => 'La ciudad', 'colonia' => 'La colonia', 'cp' => 'El código postal',
        ]);
    }

    public static function find(int $id): ?array
    {
        return DB::fetch(
            'SELECT e.*, c.id_convenio, c.fecha_inicio, c.fecha_termino, c.denominar
               FROM empresas e LEFT JOIN convenios c ON c.id_empresa = e.id_empresa
              WHERE e.id_empresa = ?',
            [$id]
        );
    }

    /** Empresa que registró un alumno. */
    public static function delUsuario(int $idUsuario): ?array
    {
        return DB::fetch('SELECT * FROM empresas WHERE id_usuario = ? ORDER BY id_empresa DESC LIMIT 1', [$idUsuario]);
    }

    public static function existeNombre(string $nombre, ?int $exceptoId = null): bool
    {
        return (bool) DB::value('SELECT COUNT(*) FROM empresas WHERE nombre_empresa = ? AND id_empresa <> ?', [$nombre, $exceptoId ?? 0]);
    }

    public static function crear(array $d, ?int $idUsuario = null): int
    {
        $campos = array_values(array_filter(self::CAMPOS, fn ($c) => array_key_exists($c, $d)));
        $cols = implode(', ', array_map(fn ($c) => "`{$c}`", $campos));
        $marks = implode(', ', array_fill(0, count($campos), '?'));
        $values = array_map(fn ($c) => $d[$c] === '' ? null : $d[$c], $campos);
        DB::execute(
            "INSERT INTO empresas (id_usuario, archivo_sat, {$cols}) VALUES (?, ?, {$marks})",
            [$idUsuario, $d['archivo_sat'] ?? null, ...$values]
        );
        return DB::lastInsertId();
    }

    public static function actualizar(int $id, array $d): void
    {
        $sets = implode(', ', array_map(fn ($c) => "`{$c}` = ?", self::CAMPOS));
        $values = array_map(fn ($c) => ($d[$c] ?? '') === '' ? null : $d[$c], self::CAMPOS);
        DB::execute("UPDATE empresas SET {$sets} WHERE id_empresa = ?", [...$values, $id]);
        if (array_key_exists('archivo_sat', $d)) {
            DB::execute('UPDATE empresas SET archivo_sat = ? WHERE id_empresa = ?', [$d['archivo_sat'], $id]);
        }
    }

    public static function eliminar(int $id): void
    {
        DB::execute('DELETE FROM empresas WHERE id_empresa = ?', [$id]);
    }

    public static function listar(): array
    {
        return DB::fetchAll(
            'SELECT e.id_empresa, e.nombre_empresa, e.sector, e.correo, e.telefono, e.archivo_sat, e.rfc,
                    e.grado, e.nombre_encargado, (c.id_convenio IS NOT NULL) AS tiene_convenio,
                    u.usuario AS registrada_por
               FROM empresas e
          LEFT JOIN convenios c ON c.id_empresa = e.id_empresa
          LEFT JOIN usuarios u ON u.id = e.id_usuario
           ORDER BY e.nombre_empresa'
        );
    }

    /** Empresas con convenio (las únicas que el alumno puede elegir para P.P. / S.S.). */
    public static function conConvenio(?string $sector = null): array
    {
        $sql = 'SELECT e.*, c.id_convenio, c.fecha_inicio, c.fecha_termino, c.denominar
                  FROM empresas e INNER JOIN convenios c ON c.id_empresa = e.id_empresa';
        $params = [];
        if ($sector) {
            $sql .= ' WHERE e.sector = ?';
            $params[] = $sector;
        }
        return DB::fetchAll($sql . ' ORDER BY e.nombre_empresa', $params);
    }
}
