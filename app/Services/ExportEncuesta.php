<?php

namespace App\Services;

use App\Models\Encuesta;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/** Exporta el directorio de egresados a Excel: hoja "Total" + una hoja por especialidad. */
class ExportEncuesta
{
    private const ENCABEZADOS = [
        'id_encuesta' => 'Id', 'horaInicio' => 'Hora Inicio', 'horaFin' => 'Hora Término', 'plantel' => 'Plantel',
        'No_plantel' => 'No. Plantel', 'apellidoP' => 'Apellido Paterno', 'apellidoM' => 'Apellido Materno',
        'nombre' => 'Nombre', 'noControl' => 'No. Control', 'genero' => 'Género', 'curp' => 'CURP',
        'carrera' => 'Carrera', 'turno' => 'Turno', 'claveLada' => 'Clave Lada', 'fijo' => 'Teléfono Fijo 1',
        'fijo2' => 'Teléfono Fijo 2', 'celular' => 'Teléfono Celular', 'correo' => 'Correo 1', 'correo2' => 'Correo 2',
        'pregunta17' => '¿A qué actividad piensas dedicarte, después de concluir tus estudios de bachillerato?',
    ];

    public static function descargar(): never
    {
        $encabezados = self::ENCABEZADOS;
        foreach (Encuesta::SATISFACCION as $n => $texto) {
            $encabezados["pregunta{$n}"] = "¿Qué tan satisfecho estás con {$texto}?";
        }
        $encabezados['pregunta27'] = 'Autorizo la solicitud y captura de datos personales';

        $libro = new Spreadsheet();
        $libro->getProperties()->setCreator('CBTis 134')->setTitle('Directorio de Egresados');
        $hojas = ['Total' => Encuesta::todas()];
        $nombresCortos = [
            'Construcción' => 'Construccion', 'Administración de Recursos Humanos' => 'Administracion',
            'Ofimática' => 'Ofimatica', 'Programación' => 'Programacion', 'Contabilidad' => 'Contabilidad',
            'Laboratorista Clínico' => 'Laboratorista',
        ];
        foreach (config('catalogos.especialidades') as $esp) {
            $hojas[$nombresCortos[$esp] ?? substr($esp, 0, 30)] = array_values(array_filter(
                $hojas['Total'],
                fn ($r) => mb_strtolower(self::sinAcentos($r['carrera'])) === mb_strtolower(self::sinAcentos($esp))
            ));
        }

        $i = 0;
        foreach ($hojas as $titulo => $filas) {
            $hoja = $i++ === 0 ? $libro->getActiveSheet() : $libro->createSheet();
            $hoja->setTitle($titulo);
            $hoja->fromArray(array_values($encabezados), null, 'A1');
            $datos = array_map(fn ($r) => array_map(fn ($k) => $r[$k] ?? '', array_keys($encabezados)), $filas);
            if ($datos) {
                $hoja->fromArray($datos, null, 'A2', true);
            }
            $ultima = $hoja->getHighestColumn();
            $hoja->getStyle("A1:{$ultima}1")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '18783C']],
            ]);
            $hoja->getStyle("A1:{$ultima}1")->getAlignment()->setWrapText(true)->setVertical('top');
            $hoja->getRowDimension(1)->setRowHeight(60);
            foreach (range(1, count($encabezados)) as $col) {
                $hoja->getColumnDimensionByColumn($col)->setWidth($col > 20 ? 28 : 18);
            }
            $hoja->freezePane('A2');
            $hoja->setAutoFilter("A1:{$ultima}" . max(1, count($datos) + 1));
        }
        $libro->setActiveSheetIndex(0);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="DirectorioEgresados_' . date('Y-m-d') . '.xlsx"');
        header('Cache-Control: max-age=0');
        (new Xlsx($libro))->save('php://output');
        exit;
    }

    private static function sinAcentos(?string $s): string
    {
        return strtr((string) $s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U']);
    }
}
