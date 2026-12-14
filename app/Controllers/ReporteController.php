<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Alumno;
use App\Models\Empresa;
use App\Models\Programa;
use App\Models\Usuario;
use App\Services\ExportEncuesta;
use App\Services\ReportePdf;

/** Reportes descargables en PDF y Excel. */
class ReporteController extends Controller
{
    /** nombre => [título, solo Vinculación] */
    public const REPORTES = [
        'alumnos' => ['Alumnos registrados en el sistema', false],
        'usuarios' => ['Cuentas de alumnos', false],
        'sin-encuesta' => ['Alumnos que no realizaron la encuesta', false],
        'empresas' => ['Empresas registradas', true],
        'convenios' => ['Empresas con convenio', true],
        'convenios-publicos' => ['Empresas con convenio (sector público)', true],
        'convenios-privados' => ['Empresas con convenio (sector privado)', true],
        'practicas' => ['Alumnos en Prácticas Profesionales', true],
        'servicio' => ['Alumnos en Servicio Social', false],
        'informes-pp' => ['Informes de Prácticas Profesionales', true],
        'informes-ss' => ['Informes de Servicio Social', false],
    ];

    public function pdf(string $nombre): void
    {
        [$titulo, $soloVinculacion] = self::REPORTES[$nombre] ?? $this->abort(404, 'El reporte no existe.');
        if ($soloVinculacion && !Auth::is(Auth::ADMIN)) {
            $this->abort(403, 'No tienes permiso para este reporte.');
        }

        switch ($nombre) {
            case 'alumnos':
                $pdf = new ReportePdf($titulo);
                $pdf->tabla(['NO. CONTROL' => 32, 'NOMBRE DEL ALUMNO' => 78, 'ESPECIALIDAD' => 66, 'SEMESTRE' => 20],
                    array_map(fn ($a) => [$a['Matricula'], nombre_completo($a), $a['especialidad'], "{$a['semestre']}° \"{$a['grupo']}\""], Alumno::listar()));
                break;
            case 'usuarios':
                $pdf = new ReportePdf($titulo);
                $pdf->tabla(['NO. CONTROL' => 34, 'NOMBRE' => 70, 'CORREO' => 70, 'ACTIVA' => 22],
                    array_map(fn ($u) => [$u['usuario'], $u['nombre'], $u['correo'], $u['activacion'] ? 'Sí' : 'No'], Usuario::alumnos()));
                break;
            case 'sin-encuesta':
                $filas = Usuario::sinEncuesta();
                $pdf = new ReportePdf($titulo, 'P', 'Total de alumnos: ' . count($filas));
                $pdf->tabla(['NO. CONTROL' => 40, 'NOMBRE DE USUARIO' => 80, 'CORREO' => 76],
                    array_map(fn ($u) => [$u['usuario'], $u['nombre'], $u['correo']], $filas));
                break;
            case 'empresas':
                $pdf = new ReportePdf($titulo);
                $pdf->tabla(['TITULAR' => 70, 'EMPRESA' => 76, 'RFC' => 30, 'SECTOR' => 20],
                    array_map(fn ($e) => [trim("{$e['grado']} {$e['nombre_encargado']}"), $e['nombre_empresa'], $e['rfc'], $e['sector']], Empresa::listar()));
                break;
            case 'convenios':
            case 'convenios-publicos':
            case 'convenios-privados':
                $sector = ['convenios-publicos' => 'Pública', 'convenios-privados' => 'Privada'][$nombre] ?? null;
                $pdf = new ReportePdf($titulo);
                $pdf->tabla(['EMPRESA' => 110, 'SECTOR' => 22, 'INICIO' => 32, 'TÉRMINO' => 32],
                    array_map(fn ($e) => [$e['nombre_empresa'], $e['sector'], fecha_es($e['fecha_inicio'], 'corta'), fecha_es($e['fecha_termino'], 'corta')], Empresa::conConvenio($sector)));
                break;
            case 'practicas':
            case 'servicio':
                $p = Programa::of($nombre === 'practicas' ? 'pp' : 'ss');
                $pdf = new ReportePdf($titulo, 'L');
                $pdf->tabla(['NO. CONTROL' => 32, 'NOMBRE DEL ALUMNO' => 75, 'EMPRESA' => 80, 'RESPONSABLE' => 70],
                    array_map(fn ($r) => [$r['Matricula'], nombre_completo($r), $r['nombre_empresa'], trim("{$r['grado_tutor']} {$r['nombre_tutor']}")], $p->inscritos()));
                break;
            case 'informes-pp':
            case 'informes-ss':
                $p = Programa::of(substr($nombre, -2));
                $cols = ['NO. CONTROL' => 32, 'ALUMNO' => 70];
                foreach ($p->rangoInformes() as $n) {
                    $cols["INFORME {$n}"] = $p->informes === 4 ? 24 : 31;
                }
                $pdf = new ReportePdf($titulo);
                $pdf->tabla($cols, array_map(function ($r) use ($p) {
                    $fila = [$r['Matricula'], nombre_completo($r)];
                    foreach ($p->rangoInformes() as $n) {
                        $fila[] = empty($r["informe_{$n}"]) ? 'Pendiente' : (($r["statusInforme{$n}"] ?? '') === 'En Revision' ? 'En revisión' : $r["statusInforme{$n}"]);
                    }
                    return $fila;
                }, $p->listadoInformes()));
                break;
        }
        $pdf->descargar(str_replace(' ', '', ucwords(str_replace('-', ' ', $nombre))) . '_' . date('Y-m-d') . '.pdf');
    }

    public function egresados(): void
    {
        ExportEncuesta::descargar();
    }
}
