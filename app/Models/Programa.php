<?php

namespace App\Models;

use App\Core\Database as DB;

/**
 * Prácticas Profesionales (pp) y Servicio Social (ss) funcionan igual;
 * esta clase concentra lo que antes estaba duplicado en ~40 archivos.
 *
 *   $pp = Programa::of('pp');   $ss = Programa::of('ss');
 */
final class Programa
{
    private const DEF = [
        'pp' => [
            'tabla' => 'practicas', 'status' => 'StatusPP', 'fechas' => 'FechaPP', 'informes' => 3,
            'nombre' => 'Prácticas Profesionales', 'corto' => 'P.P.', 'slug' => 'practicas',
            'carta' => 'formato_pp', 'liberacion' => 'liberacion_pp', 'icono' => 'bi-briefcase',
        ],
        'ss' => [
            'tabla' => 'servicios', 'status' => 'StatusSS', 'fechas' => 'FechaSS', 'informes' => 4,
            'nombre' => 'Servicio Social', 'corto' => 'S.S.', 'slug' => 'servicio',
            'carta' => 'formato_ss', 'liberacion' => 'liberacion_ss', 'icono' => 'bi-people',
        ],
    ];

    public readonly string $tipo;
    public readonly string $tabla;
    public readonly string $tablaStatus;
    public readonly string $tablaFechas;
    public readonly int $informes;
    public readonly string $nombre;
    public readonly string $corto;
    public readonly string $slug;
    public readonly string $formatoCarta;
    public readonly string $formatoLiberacion;
    public readonly string $icono;

    private function __construct(string $tipo)
    {
        $d = self::DEF[$tipo] ?? throw new \InvalidArgumentException("Programa desconocido: {$tipo}");
        $this->tipo = $tipo;
        $this->tabla = $d['tabla'];
        $this->tablaStatus = $d['status'];
        $this->tablaFechas = $d['fechas'];
        $this->informes = $d['informes'];
        $this->nombre = $d['nombre'];
        $this->corto = $d['corto'];
        $this->slug = $d['slug'];
        $this->formatoCarta = $d['carta'];
        $this->formatoLiberacion = $d['liberacion'];
        $this->icono = $d['icono'];
    }

    public static function of(string $tipo): self
    {
        static $cache = [];
        return $cache[$tipo] ??= new self($tipo);
    }

    /** Nombre visible de cada informe. El último siempre es el "Informe final". */
    public function nombreInforme(int $n): string
    {
        return $n === $this->informes ? 'Informe final' : "Informe mensual No. {$n}";
    }

    public function rangoInformes(): array
    {
        return range(1, $this->informes);
    }

    // ------------------------------------------------------------------ registro

    /** Registro del alumno en el programa + datos de la empresa y del alumno. */
    public function registro(string $matricula): ?array
    {
        return DB::fetch(
            "SELECT p.*, s.*, a.nombre, a.apellidoP, a.apellidoM, a.telefono, a.semestre, a.grupo, a.turno,
                    a.especialidad, a.Sexo, a.Matricula,
                    e.nombre_empresa, e.correo AS correo_empresa, e.telefono AS telefono_empresa, e.sector,
                    e.web, e.grado, e.nombre_encargado, e.cargo, e.domicilio AS domicilio_empresa
               FROM alumnos a
          LEFT JOIN {$this->tabla} p ON p.Matricula = a.Matricula
          LEFT JOIN {$this->tablaStatus} s ON s.Matricula = a.Matricula
          LEFT JOIN empresas e ON e.id_empresa = p.id_convenio
              WHERE a.Matricula = ?",
            [$matricula]
        );
    }

    public function estaRegistrado(?array $registro): bool
    {
        return $registro && !empty($registro['nombre_tutor']) && !empty($registro['id_convenio']);
    }

    public function guardarRegistro(string $matricula, array $d): void
    {
        DB::execute(
            "INSERT INTO {$this->tabla} (Matricula, id_convenio, grado_tutor, nombre_tutor, cargo_tutor, area)
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE id_convenio = VALUES(id_convenio), grado_tutor = VALUES(grado_tutor),
                 nombre_tutor = VALUES(nombre_tutor), cargo_tutor = VALUES(cargo_tutor), area = VALUES(area)",
            [$matricula, $d['id_convenio'], $d['grado_tutor'], $d['nombre_tutor'], $d['cargo_tutor'], $d['area']]
        );
        DB::execute("INSERT IGNORE INTO {$this->tablaStatus} (Matricula) VALUES (?)", [$matricula]);
    }

    /** Da de baja al alumno del programa (borra registro, informes y estatus). */
    public function reiniciar(string $matricula): void
    {
        $registro = $this->registro($matricula);
        foreach ($this->rangoInformes() as $n) {
            if (!empty($registro["informe_{$n}"])) {
                @unlink($this->rutaInforme($registro["informe_{$n}"], $n));
            }
        }
        DB::transaction(function () use ($matricula) {
            DB::execute("DELETE FROM {$this->tabla} WHERE Matricula = ?", [$matricula]);
            DB::execute("DELETE FROM {$this->tablaStatus} WHERE Matricula = ?", [$matricula]);
            DB::execute("INSERT INTO {$this->tabla} (Matricula) VALUES (?)", [$matricula]);
            DB::execute("INSERT INTO {$this->tablaStatus} (Matricula) VALUES (?)", [$matricula]);
        });
    }

    /** Alumnos inscritos (con tutor y empresa asignados). */
    public function inscritos(): array
    {
        return DB::fetchAll(
            "SELECT p.Matricula, a.nombre, a.apellidoP, a.apellidoM, a.especialidad, u.correo,
                    p.grado_tutor, p.nombre_tutor, p.cargo_tutor, p.area, e.nombre_empresa, e.id_empresa
               FROM {$this->tabla} p
         INNER JOIN alumnos a ON a.Matricula = p.Matricula
         INNER JOIN usuarios u ON u.id = a.id_alumno
         INNER JOIN empresas e ON e.id_empresa = p.id_convenio
           ORDER BY e.nombre_empresa, a.apellidoP"
        );
    }

    public function contarInscritos(): int
    {
        return (int) DB::value("SELECT COUNT(*) FROM {$this->tabla} p INNER JOIN empresas e ON e.id_empresa = p.id_convenio WHERE p.nombre_tutor IS NOT NULL");
    }

    // ------------------------------------------------------------------ informes

    public function listadoInformes(): array
    {
        $cols = implode(', ', array_map(fn ($n) => "p.informe_{$n}, s.statusInforme{$n}", $this->rangoInformes()));
        return DB::fetchAll(
            "SELECT a.Matricula, a.nombre, a.apellidoP, a.apellidoM, {$cols}
               FROM {$this->tabla} p
         INNER JOIN alumnos a ON a.Matricula = p.Matricula
          LEFT JOIN {$this->tablaStatus} s ON s.Matricula = p.Matricula
              WHERE p.nombre_tutor IS NOT NULL
           ORDER BY a.apellidoP, a.nombre"
        );
    }

    public function dirInformes(): string
    {
        return storage_path("informes/{$this->tipo}");
    }

    /** Ruta física del PDF. Soporta archivos del sistema anterior (solo nombre, en carpetas InformesN). */
    public function rutaInforme(string $archivo, int $n): string
    {
        if (str_contains($archivo, '/')) {
            return storage_path('informes/' . $archivo);
        }
        return storage_path("informes/legacy/Informes{$n}/" . basename($archivo));
    }

    public function guardarInforme(string $matricula, int $n, string $archivoRelativo): void
    {
        $this->validarNumero($n);
        DB::transaction(function () use ($matricula, $n, $archivoRelativo) {
            DB::execute("UPDATE {$this->tabla} SET informe_{$n} = ? WHERE Matricula = ?", [$archivoRelativo, $matricula]);
            DB::execute("INSERT IGNORE INTO {$this->tablaStatus} (Matricula) VALUES (?)", [$matricula]);
            DB::execute("UPDATE {$this->tablaStatus} SET statusInforme{$n} = 'En Revision' WHERE Matricula = ?", [$matricula]);
        });
    }

    public function eliminarInforme(string $matricula, int $n): void
    {
        $this->validarNumero($n);
        $archivo = DB::value("SELECT informe_{$n} FROM {$this->tabla} WHERE Matricula = ?", [$matricula]);
        if ($archivo) {
            @unlink($this->rutaInforme($archivo, $n));
        }
        DB::execute("UPDATE {$this->tabla} SET informe_{$n} = NULL WHERE Matricula = ?", [$matricula]);
        DB::execute("UPDATE {$this->tablaStatus} SET statusInforme{$n} = 'En Revision' WHERE Matricula = ?", [$matricula]);
    }

    public function cambiarEstatus(string $matricula, int $n, string $estatus): void
    {
        $this->validarNumero($n);
        DB::execute("INSERT IGNORE INTO {$this->tablaStatus} (Matricula) VALUES (?)", [$matricula]);
        DB::execute("UPDATE {$this->tablaStatus} SET statusInforme{$n} = ? WHERE Matricula = ?", [$estatus, $matricula]);
    }

    public function validarNumero(int $n): void
    {
        if ($n < 1 || $n > $this->informes) {
            throw new \InvalidArgumentException('Número de informe no válido.');
        }
    }

    // ------------------------------------------------------------------ fechas

    public function fechas(): array
    {
        $vacias = array_fill_keys($this->camposFecha(), null);
        return array_merge($vacias, DB::fetch("SELECT * FROM {$this->tablaFechas} WHERE id = 1") ?? []);
    }

    public function camposFecha(): array
    {
        return ['fecha_inicio', 'fecha_termino', ...array_map(fn ($n) => "fecha_informe_{$n}", $this->rangoInformes())];
    }

    public function guardarFechas(array $d): void
    {
        $campos = $this->camposFecha();
        $cols = implode(', ', $campos);
        $marks = implode(', ', array_fill(0, count($campos), '?'));
        $updates = implode(', ', array_map(fn ($c) => "{$c} = VALUES({$c})", $campos));
        DB::execute(
            "INSERT INTO {$this->tablaFechas} (id, {$cols}) VALUES (1, {$marks}) ON DUPLICATE KEY UPDATE {$updates}",
            array_map(fn ($c) => $d[$c] ?: null, $campos)
        );
    }

    /** ¿Ya se puede entregar el informe N? (si no hay fecha definida, se permite). */
    public function informeDisponible(int $n, ?array $fechas = null): bool
    {
        $fecha = ($fechas ?? $this->fechas())["fecha_informe_{$n}"] ?? null;
        return !$fecha || strtotime(date('Y-m-d')) >= strtotime($fecha);
    }
}
