<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Alumno;
use App\Models\Empresa;
use App\Models\Encuesta;
use App\Models\Estadistica;
use App\Models\Programa;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (Auth::isAlumno()) {
            $this->alumno();
            return;
        }
        $this->view('dashboard/admin', [
            'titulo' => 'Inicio',
            'resumen' => Estadistica::resumen(),
            'informesPP' => Auth::is(Auth::ADMIN) ? Estadistica::informes('pp') : null,
            'informesSS' => Estadistica::informes('ss'),
        ]);
    }

    private function alumno(): void
    {
        $user = Auth::user();
        $alumno = Alumno::findByUsuarioId((int) $user['id']);
        $matricula = $user['usuario'];
        $programas = [];
        foreach (['pp', 'ss'] as $tipo) {
            $p = Programa::of($tipo);
            $registro = $p->registro($matricula);
            $programas[$tipo] = [
                'programa' => $p,
                'registro' => $registro,
                'inscrito' => $p->estaRegistrado($registro),
                'fechas' => $p->fechas(),
            ];
        }
        $this->view('dashboard/alumno', [
            'titulo' => 'Inicio',
            'alumno' => $alumno,
            'datosCompletos' => Alumno::datosCompletos($alumno),
            'empresa' => Empresa::delUsuario((int) $user['id']),
            'programas' => $programas,
            'encuesta' => Encuesta::deAlumno($matricula),
        ]);
    }

    /** Guía en PDF para contestar la encuesta de egresados. */
    public function guia(): void
    {
        $this->sendFile(resource_path('docs/GuiaEncuestaEgresados.pdf'), 'GuiaEncuestaEgresados.pdf', 'application/pdf', true);
    }
}
