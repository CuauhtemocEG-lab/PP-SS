<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumno;

/** Administración de datos personales de los alumnos. */
class AlumnoController extends Controller
{
    public function index(): void
    {
        $this->view('alumnos/index', ['titulo' => 'Alumnos']);
    }

    private function alumno(string $matricula): array
    {
        return Alumno::findByMatricula($matricula) ?? $this->abort(404, 'El alumno no existe.');
    }

    public function edit(string $matricula): void
    {
        $alumno = $this->alumno($matricula);
        $this->view('alumno/datos', [
            'titulo' => 'Editar alumno',
            'alumno' => $alumno,
            'accion' => url("alumnos/{$matricula}/editar"),
            'modoAdmin' => true,
        ]);
    }

    public function update(string $matricula): void
    {
        $this->alumno($matricula);
        $d = $this->request->only(Alumno::CAMPOS);
        $errors = Alumno::validar($d);
        if ($errors) {
            $this->backWithErrors(array_values($errors), "/alumnos/{$matricula}/editar");
        }
        Alumno::actualizar($matricula, $d);
        flash('success', 'Los datos del alumno se actualizaron.');
        redirect('/alumnos');
    }
}
