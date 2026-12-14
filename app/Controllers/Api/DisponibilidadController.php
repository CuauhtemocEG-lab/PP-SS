<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Empresa;
use App\Models\Usuario;

/** Verifica en vivo si un No. de control, correo o empresa ya están registrados. */
class DisponibilidadController extends Controller
{
    public function check(): void
    {
        $campo = (string) $this->request->input('campo', '');
        $valor = (string) $this->request->input('valor', '');
        if ($valor === '') {
            $this->json(['ok' => true, 'disponible' => null]);
        }
        $existe = match ($campo) {
            'usuario' => Usuario::existeUsuario($valor),
            'correo' => Usuario::existeCorreo($valor),
            'empresa' => Empresa::existeNombre($valor),
            default => $this->json(['ok' => false, 'message' => 'Campo no válido.'], 422),
        };
        $mensajes = [
            'usuario' => ['Número de control disponible', 'Este número de control ya está registrado'],
            'correo' => ['Correo disponible', 'Este correo ya está registrado'],
            'empresa' => ['Nombre disponible', 'Ya existe una empresa con este nombre'],
        ];
        $this->json(['ok' => true, 'disponible' => !$existe, 'message' => $mensajes[$campo][$existe ? 1 : 0]]);
    }
}
