<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Alumno;
use App\Models\Usuario;

/** Administración de cuentas de alumnos. */
class UsuarioController extends Controller
{
    public function index(): void
    {
        $this->view('usuarios/index', ['titulo' => 'Cuentas de alumnos']);
    }

    /** Alta manual de un alumno (cuenta ya activada). Responde JSON al modal. */
    public function store(): void
    {
        $d = $this->request->only(['usuario', 'nombre', 'correo']);
        $d['password'] = (string) ($_POST['password'] ?? '');
        $errors = Validator::make($d, [
            'usuario' => 'required|digits:14',
            'nombre' => 'required|max:100',
            'correo' => 'required|email|max:120',
            'password' => 'required|password',
        ], ['usuario' => 'El número de control', 'nombre' => 'El nombre', 'correo' => 'El correo', 'password' => 'La contraseña']);
        if (!isset($errors['usuario']) && Usuario::existeUsuario($d['usuario'])) {
            $errors['usuario'] = 'El número de control ya está registrado.';
        }
        if (!isset($errors['correo']) && Usuario::existeCorreo($d['correo'])) {
            $errors['correo'] = 'El correo ya está registrado.';
        }
        if ($errors) {
            $this->json(['ok' => false, 'message' => implode(' ', $errors)], 422);
        }
        Alumno::crearConCuenta($d + ['activacion' => 1]);
        $this->json(['ok' => true, 'message' => "La cuenta {$d['usuario']} se creó y ya está activa."]);
    }

    private function cuenta(string $usuario): array
    {
        $u = Usuario::findByUsuario($usuario);
        if (!$u || (int) $u['id_tipo'] !== Auth::ALUMNO) {
            $this->abort(404, 'La cuenta no existe.');
        }
        return $u;
    }

    public function edit(string $usuario): void
    {
        $this->view('usuarios/edit', ['titulo' => 'Editar cuenta', 'cuenta' => $this->cuenta($usuario)]);
    }

    public function update(string $usuario): void
    {
        $u = $this->cuenta($usuario);
        $d = $this->request->only(['usuario', 'nombre', 'correo']);
        $d['activacion'] = isset($_POST['activacion']) ? 1 : 0;
        $errors = Validator::make($d, [
            'usuario' => 'required|digits:14',
            'nombre' => 'required|max:100',
            'correo' => 'required|email|max:120',
        ], ['usuario' => 'El número de control', 'nombre' => 'El nombre', 'correo' => 'El correo']);
        if (!isset($errors['usuario']) && Usuario::existeUsuario($d['usuario'], (int) $u['id'])) {
            $errors['usuario'] = 'Ese número de control ya pertenece a otra cuenta.';
        }
        if (!isset($errors['correo']) && Usuario::existeCorreo($d['correo'], (int) $u['id'])) {
            $errors['correo'] = 'Ese correo ya pertenece a otra cuenta.';
        }
        if ($errors) {
            $this->backWithErrors(array_values($errors), "/usuarios/{$usuario}/editar");
        }
        Usuario::actualizar((int) $u['id'], $d);
        if ($pass = (string) ($_POST['password'] ?? '')) {
            if (!Validator::passwordSegura($pass)) {
                $this->backWithErrors(['La nueva contraseña debe tener al menos 8 caracteres, con letras y números.'], "/usuarios/{$d['usuario']}/editar");
            }
            Usuario::cambiarPassword((int) $u['id'], $pass);
        }
        flash('success', 'La cuenta se actualizó correctamente.');
        redirect('/usuarios');
    }

    public function destroy(string $usuario): void
    {
        $u = $this->cuenta($usuario);
        Usuario::eliminar((int) $u['id']);
        flash('success', "La cuenta {$usuario} y todos sus registros fueron eliminados.");
        redirect($this->request->input('volver') === 'alumnos' ? '/alumnos' : '/usuarios');
    }
}
