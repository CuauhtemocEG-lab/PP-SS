<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Alumno;
use App\Services\Mailer;

/** Envío de correos a alumnos desde el panel (con archivo adjunto opcional). */
class CorreoController extends Controller
{
    public function enviar(): void
    {
        $d = $this->request->only(['matricula', 'asunto', 'mensaje']);
        $errors = Validator::make($d, ['matricula' => 'required', 'asunto' => 'required|max:150', 'mensaje' => 'required|max:5000'],
            ['matricula' => 'El alumno', 'asunto' => 'El asunto', 'mensaje' => 'El mensaje']);
        $alumno = $errors ? null : Alumno::findByMatricula($d['matricula']);
        if (!$errors && !$alumno) {
            $errors[] = 'El alumno no existe.';
        }
        if ($errors) {
            $this->json(['ok' => false, 'message' => implode(' ', $errors)], 422);
        }

        $adjuntos = [];
        if ($file = $this->request->file('documento')) {
            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 10 * 1024 * 1024) {
                $this->json(['ok' => false, 'message' => 'El archivo adjunto no es válido o pesa más de 10 MB.'], 422);
            }
            $adjuntos[] = ['ruta' => $file['tmp_name'], 'nombre' => basename($file['name'])];
        }

        $nombre = nombre_completo($alumno) ?: $alumno['nombre_usuario'];
        try {
            Mailer::enviar($alumno['correo'], $nombre, $d['asunto'], nl2br(e($d['mensaje'])), $adjuntos);
        } catch (\RuntimeException $e) {
            $this->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }
        $this->json(['ok' => true, 'message' => "Correo enviado a {$alumno['correo']}."]);
    }
}
