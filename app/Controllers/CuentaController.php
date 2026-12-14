<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Usuario;

/** Acciones sobre la propia cuenta y alta de administradores. */
class CuentaController extends Controller
{
    public function cambiarPassword(): void
    {
        $user = Auth::user();
        $d = [
            'actual' => (string) ($_POST['actual'] ?? ''),
            'password' => (string) ($_POST['password'] ?? ''),
            'con_password' => (string) ($_POST['con_password'] ?? ''),
        ];
        $errors = Validator::make($d, [
            'actual' => 'required',
            'password' => 'required|password',
            'con_password' => 'required|same:password',
        ], ['actual' => 'La contraseña actual', 'password' => 'La nueva contraseña', 'con_password' => 'La confirmación']);
        if (!$errors && !Usuario::verificarPassword($user, $d['actual'])) {
            $errors[] = 'La contraseña actual no es correcta.';
        }
        if ($errors) {
            $this->json(['ok' => false, 'message' => implode(' ', $errors)], 422);
        }
        Usuario::cambiarPassword((int) $user['id'], $d['password']);
        $this->json(['ok' => true, 'message' => 'Tu contraseña se actualizó correctamente.']);
    }

    /** Vinculación puede crear administradores de ambos tipos; Servicio Social solo de su tipo. */
    public function agregarAdmin(): void
    {
        $d = $this->request->only(['nombre', 'correo', 'tipo']);
        $d['password'] = (string) ($_POST['password'] ?? '');
        $d['con_password'] = (string) ($_POST['con_password'] ?? '');
        $tipo = Auth::is(Auth::ADMIN) ? (int) ($d['tipo'] ?: Auth::ADMIN) : Auth::ADMIN_SS;
        if (!in_array($tipo, [Auth::ADMIN, Auth::ADMIN_SS], true)) {
            $tipo = Auth::ADMIN_SS;
        }

        $errors = Validator::make($d, [
            'nombre' => 'required|max:100',
            'correo' => 'required|email|max:120',
            'password' => 'required|password',
            'con_password' => 'required|same:password',
        ], ['nombre' => 'El nombre', 'correo' => 'El correo', 'password' => 'La contraseña', 'con_password' => 'La confirmación']);
        if (!isset($errors['correo']) && Usuario::existeCorreo($d['correo'])) {
            $errors['correo'] = "El correo {$d['correo']} ya está registrado.";
        }
        if ($errors) {
            $this->json(['ok' => false, 'message' => implode(' ', $errors)], 422);
        }
        Usuario::crearAdmin($d['nombre'], $d['correo'], $d['password'], $tipo);
        $this->json(['ok' => true, 'message' => 'Administrador de ' . Auth::nombreRol($tipo) . ' creado. Ya puede iniciar sesión con su correo.']);
    }
}
