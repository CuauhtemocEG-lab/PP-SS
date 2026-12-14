<?php

namespace App\Models;

use App\Core\Database as DB;

/** Tabla `formatos`: nombre de las plantillas .docx vigentes. */
class Formato
{
    public const TIPOS = [
        'formato_pp' => ['Carta de presentación', 'Prácticas Profesionales', 'pp'],
        'liberacion_pp' => ['Carta de liberación', 'Prácticas Profesionales', 'pp'],
        'formato_ss' => ['Carta de presentación', 'Servicio Social', 'ss'],
        'liberacion_ss' => ['Carta de liberación', 'Servicio Social', 'ss'],
        'formato_convenio' => ['Convenio de colaboración', 'Empresas', 'convenio'],
    ];

    public static function todos(): array
    {
        return DB::fetch('SELECT * FROM formatos WHERE id = 1') ?? [];
    }

    public static function archivo(string $campo): ?string
    {
        if (!array_key_exists($campo, self::TIPOS)) {
            throw new \InvalidArgumentException("Formato desconocido: {$campo}");
        }
        return self::todos()[$campo] ?? null;
    }

    public static function ruta(string $campo): ?string
    {
        $archivo = self::archivo($campo);
        return $archivo ? storage_path('plantillas/' . $archivo) : null;
    }

    public static function actualizar(string $campo, string $archivo): void
    {
        if (!array_key_exists($campo, self::TIPOS)) {
            throw new \InvalidArgumentException("Formato desconocido: {$campo}");
        }
        DB::execute("INSERT INTO formatos (id, `{$campo}`) VALUES (1, ?) ON DUPLICATE KEY UPDATE `{$campo}` = VALUES(`{$campo}`)", [$archivo]);
    }
}
