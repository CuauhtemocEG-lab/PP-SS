<?php

namespace App\Controllers\Api;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Alumno;
use App\Models\Empresa;
use App\Models\Programa;
use App\Models\Usuario;

/**
 * Endpoints JSON que alimentan las tablas (DataTables) del panel.
 * Devuelven datos crudos; los botones de acción se dibujan en el navegador (public/assets/js/tablas.js).
 */
class TablaController extends Controller
{
    public function usuarios(): void
    {
        $this->json(['data' => Usuario::alumnos()]);
    }

    public function alumnos(): void
    {
        $this->json(['data' => Alumno::listar()]);
    }

    public function empresas(): void
    {
        $this->json(['data' => Empresa::listar()]);
    }

    public function convenios(): void
    {
        $this->json(['data' => Empresa::conConvenio()]);
    }

    public function programa(string $programa): void
    {
        $this->json(['data' => Programa::of($programa)->inscritos()]);
    }

    public function informes(string $programa): void
    {
        $p = Programa::of($programa);
        $filas = array_map(function ($r) use ($p) {
            $informes = [];
            foreach ($p->rangoInformes() as $n) {
                $informes[] = ['entregado' => !empty($r["informe_{$n}"]), 'estatus' => $r["statusInforme{$n}"] ?? 'En Revision'];
            }
            return ['Matricula' => $r['Matricula'], 'nombre' => nombre_completo($r), 'informes' => $informes];
        }, $p->listadoInformes());
        $this->json(['data' => $filas, 'total_informes' => $p->informes]);
    }

    /** Datos de una empresa con convenio (para autocompletar formularios). */
    public function empresa(string $id): void
    {
        $e = Empresa::find((int) $id);
        if (!$e || (Auth::isAlumno() && !$e['id_convenio'])) {
            $this->json(['ok' => false, 'message' => 'Empresa no encontrada.'], 404);
        }
        $this->json(['ok' => true, 'data' => [
            'id_empresa' => $e['id_empresa'], 'nombre_empresa' => $e['nombre_empresa'], 'correo' => $e['correo'],
            'telefono' => $e['telefono'], 'sector' => $e['sector'], 'web' => $e['web'], 'grado' => $e['grado'],
            'nombre_encargado' => $e['nombre_encargado'], 'cargo' => $e['cargo'], 'domicilio' => $e['domicilio'],
        ]]);
    }
}
