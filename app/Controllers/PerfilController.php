<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Alumno;

/** "Mis datos": el alumno captura su información personal y escolar. */
class PerfilController extends Controller
{
    public function show(): void
    {
        $this->view('alumno/datos', [
            'titulo' => 'Mis datos',
            'alumno' => Alumno::findByUsuarioId((int) Auth::id()) ?? [],
            'accion' => url('mis-datos'),
        ]);
    }

    public function update(): void
    {
        $d = $this->request->only(Alumno::CAMPOS);
        $errors = Alumno::validar($d);
        if ($errors) {
            $this->backWithErrors(array_values($errors), '/mis-datos');
        }
        Alumno::actualizar(Auth::user()['usuario'], $d);
        flash('success', 'Tus datos se guardaron correctamente.');
        redirect('/mis-datos');
    }
}
