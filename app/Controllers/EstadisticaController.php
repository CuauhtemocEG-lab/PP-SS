<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Encuesta;
use App\Models\Estadistica;

class EstadisticaController extends Controller
{
    public function index(): void
    {
        $vinculacion = Auth::is(Auth::ADMIN);
        $this->view('estadisticas/index', [
            'titulo' => 'Estadísticas',
            'resumen' => Estadistica::resumen(),
            'graficas' => array_filter([
                'turno' => ['Alumnos por turno', Estadistica::alumnosPor('turno'), 'doughnut'],
                'especialidad' => ['Alumnos por especialidad', Estadistica::alumnosPor('especialidad'), 'bar'],
                'sexo' => ['Alumnos por sexo', Estadistica::alumnosPor('Sexo'), 'doughnut'],
                'convenios' => $vinculacion ? ['Convenios por sector', Estadistica::conveniosPorSector(), 'doughnut'] : null,
                'pp_especialidad' => $vinculacion ? ['Prácticas profesionales por especialidad', Estadistica::programaPor('pp', 'especialidad'), 'bar'] : null,
                'pp_sector' => $vinculacion ? ['Prácticas profesionales por sector', Estadistica::programaPor('pp', 'sector'), 'doughnut'] : null,
                'ss_especialidad' => ['Servicio social por especialidad', Estadistica::programaPor('ss', 'especialidad'), 'bar'],
                'ss_sector' => ['Servicio social por sector', Estadistica::programaPor('ss', 'sector'), 'doughnut'],
                'encuesta_actividad' => ['Encuesta: actividad después del bachillerato', Encuesta::porActividad(), 'bar'],
            ]),
            'promedios' => Encuesta::promedios(),
        ]);
    }
}
