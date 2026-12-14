<?php

namespace App\Services;

use App\Models\Formato;
use App\Models\Programa;
use PhpOffice\PhpWord\TemplateProcessor;

/**
 * Genera documentos Word a partir de las plantillas de storage/plantillas.
 * Las plantillas usan marcadores ${variable} (los mismos del sistema anterior).
 */
class Documentos
{
    /** Carta de presentación (P.P. o S.S.). */
    public static function cartaPresentacion(Programa $p, array $r): string
    {
        return self::generar($p->formatoCarta, [
            'fecha' => fecha_es(date('Y-m-d'), 'mes-dia'),
            'nombre' => $r['nombre'],
            'apellidop' => $r['apellidoP'],
            'apellidom' => $r['apellidoM'],
            'gt' => mb_strtoupper((string) $r['grado_tutor']),
            'nombret' => mb_strtoupper((string) $r['nombre_tutor']),
            'cargot' => mb_strtoupper((string) $r['cargo_tutor']),
            'area' => mb_strtoupper((string) $r['area']),
            'g' => mb_strtoupper((string) $r['grupo']),
            's' => $r['semestre'],
            'especialidad' => $r['especialidad'],
        ]);
    }

    /** Carta de liberación (P.P. o S.S.). */
    public static function cartaLiberacion(Programa $p, array $alumno): string
    {
        $fechas = $p->fechas();
        $hoy = fecha_es(date('Y-m-d'));
        return self::generar($p->formatoLiberacion, [
            'fecha' => $hoy,
            'nombre' => $alumno['nombre'],
            'apellidop' => $alumno['apellidoP'],
            'apellidom' => $alumno['apellidoM'],
            'especialidad' => $alumno['especialidad'],
            'nocontrol' => $alumno['Matricula'],
            'fechainicio' => fecha_es($fechas['fecha_inicio']),
            'fechatermino' => fecha_es($fechas['fecha_termino']),
            'fecha-hoy' => mb_strtolower($hoy),
        ]);
    }

    /** Convenio de colaboración con una empresa. */
    public static function convenio(array $e): string
    {
        $up = fn ($v) => mb_strtoupper((string) $v);
        return self::generar('formato_convenio', [
            'nombre_empresa' => $up($e['nombre_empresa']),
            'grado' => $e['grado'],
            'nombre_encargado' => $up($e['nombre_encargado']),
            'telefono' => $e['telefono'],
            'cargo' => $up($e['cargo']),
            'oficio' => $up($e['oficio']),
            'fecha' => $up(fecha_es($e['fecha'])),
            'giro_org' => $up($e['giro_org']),
            'rfc' => $up($e['rfc']),
            'correo' => $up($e['correo']),
            'domicilio' => $up($e['domicilio']),
            'colonia' => $up($e['colonia']),
            'ciudad' => $up($e['ciudad']),
            'cp' => $e['cp'],
            'denominar' => $up($e['denominar']),
            'fecha_inicio' => $up(fecha_es($e['fecha_inicio'])),
            'fecha_termino' => $up(fecha_es($e['fecha_termino'])),
            'fecha-hoy' => $up('el ' . fecha_es(date('Y-m-d'))),
        ]);
    }

    /** Rellena la plantilla y devuelve la ruta de un archivo temporal .docx. */
    private static function generar(string $formato, array $valores): string
    {
        $plantilla = Formato::ruta($formato);
        if (!$plantilla || !is_file($plantilla)) {
            throw new \RuntimeException('No se encontró la plantilla del documento. Súbela en "Formatos".');
        }
        $tp = new TemplateProcessor($plantilla);
        foreach ($valores as $k => $v) {
            $tp->setValue($k, htmlspecialchars((string) ($v ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        }
        $base = tempnam(storage_path('tmp'), 'doc');
        $destino = $base . '.docx';
        $tp->saveAs($destino);
        register_shutdown_function(function () use ($base, $destino) {
            @unlink($base);
            @unlink($destino);
        });
        return $destino;
    }
}
