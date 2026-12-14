<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Alumno;
use App\Models\Encuesta;

/** Encuesta de salida / directorio de egresados. */
class EncuestaController extends Controller
{
    public function show(): void
    {
        $user = Auth::user();
        $this->view('encuesta/form', [
            'titulo' => 'Encuesta de egresados',
            'respuesta' => Encuesta::deAlumno($user['usuario']),
            'alumno' => Alumno::findByUsuarioId((int) $user['id']) ?? [],
            'usuario' => $user,
            'inicio' => date('Y-m-d H:i:s'),
        ]);
    }

    public function save(): void
    {
        $matricula = Auth::user()['usuario'];
        if (Encuesta::deAlumno($matricula)) {
            flash('info', 'Ya contestaste la encuesta. ¡Gracias!');
            redirect('/encuesta');
        }

        $d = $this->request->only(Encuesta::COLUMNAS);
        $d['curp'] = mb_strtoupper((string) $d['curp']);
        if ($d['pregunta17'] === 'Otra') {
            $d['pregunta17'] = 'Otra: ' . mb_substr((string) $this->request->input('pregunta17_otra', ''), 0, 140);
        }
        $d['horaInicio'] = strtotime((string) $d['horaInicio']) ? date('Y-m-d H:i:s', strtotime((string) $d['horaInicio'])) : null;

        $reglas = [
            'plantel' => 'required|in:CBTIS,CETIS',
            'No_plantel' => 'required|numeric|max:10',
            'grupo' => 'required|max:10',
            'apellidoP' => 'required|max:60',
            'apellidoM' => 'required|max:60',
            'nombre' => 'required|max:80',
            'noControl' => 'required|digits:14',
            'genero' => 'required|in:Mujer,Hombre',
            'curp' => 'required|regex:/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$/',
            'carrera' => 'required|in:especialidades',
            'turno' => 'required|in:turnos',
            'claveLada' => 'required|regex:/^\d{2,3}$/',
            'fijo' => 'required|regex:/^\d{7,10}$/',
            'fijo2' => 'regex:/^\d{7,10}$/',
            'celular' => 'required|digits:10',
            'correo' => 'required|email|max:120',
            'correo2' => 'email|max:120',
            'pregunta17' => 'required|max:150',
            'pregunta27' => 'required|in:Acepto',
        ];
        $etiquetas = [
            'plantel' => 'Pregunta 1 (plantel)', 'No_plantel' => 'Pregunta 2 (número de plantel)', 'grupo' => 'Pregunta 3 (grupo)',
            'apellidoP' => 'Pregunta 4 (apellido paterno)', 'apellidoM' => 'Pregunta 5 (apellido materno)', 'nombre' => 'Pregunta 6 (nombre)',
            'noControl' => 'Pregunta 7 (número de control)', 'genero' => 'Pregunta 8 (género)', 'curp' => 'Pregunta 9 (CURP)',
            'carrera' => 'Pregunta 10 (carrera técnica)', 'turno' => 'Pregunta 11 (turno)', 'claveLada' => 'Pregunta 12 (clave lada)',
            'fijo' => 'Pregunta 13 (teléfono fijo)', 'fijo2' => 'Pregunta 14 (teléfono fijo 2)', 'celular' => 'Pregunta 15 (celular)',
            'correo' => 'Pregunta 16 (correo)', 'correo2' => 'Pregunta 17 (correo 2)', 'pregunta17' => 'Pregunta 18 (actividad)',
            'pregunta27' => 'La autorización de uso de datos',
        ];
        foreach (array_keys(Encuesta::SATISFACCION) as $i => $n) {
            $reglas["pregunta{$n}"] = 'required|in:1,2,3,4';
            $etiquetas["pregunta{$n}"] = 'Pregunta ' . (19 + $i);
        }
        $errors = Validator::make($d, $reglas, $etiquetas);
        if ($errors) {
            $this->backWithErrors(array_values($errors), '/encuesta');
        }

        Encuesta::crear($matricula, $d);
        flash('success', '¡Gracias! Tu encuesta se guardó correctamente.');
        redirect('/encuesta');
    }
}
