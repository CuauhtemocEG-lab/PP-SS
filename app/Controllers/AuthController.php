<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Alumno;
use App\Models\Usuario;
use App\Services\Mailer;

class AuthController extends Controller
{
    private const MAX_INTENTOS = 5;
    private const BLOQUEO_SEGUNDOS = 120;

    // ----------------------------------------------------------- login alumno

    public function showLogin(): void
    {
        $this->view('auth/login', ['titulo' => 'Iniciar sesión'], 'layouts/auth');
    }

    public function login(): void
    {
        $this->iniciarSesion(
            $this->request->input('usuario', ''),
            (string) ($_POST['password'] ?? ''),
            fn (string $u) => Usuario::findByUsuario($u),
            [Auth::ALUMNO],
            '/login',
            'Número de control o contraseña incorrectos.'
        );
    }

    // ----------------------------------------------------------- login admin

    public function showAdminLogin(): void
    {
        $this->view('auth/admin-login', ['titulo' => 'Acceso administrativo'], 'layouts/auth');
    }

    public function adminLogin(): void
    {
        $this->iniciarSesion(
            $this->request->input('correo', ''),
            (string) ($_POST['password'] ?? ''),
            fn (string $c) => Usuario::findByCorreo($c),
            [Auth::ADMIN, Auth::ADMIN_SS],
            '/admin/login',
            'Correo o contraseña incorrectos.'
        );
    }

    private function iniciarSesion(string $identificador, string $password, callable $buscar, array $tipos, string $volver, string $errorGenerico): void
    {
        Session::flash('_old_input', ['usuario' => $identificador, 'correo' => $identificador]);

        $bloqueo = Session::get('_login_bloqueo', 0);
        if ($bloqueo > time()) {
            flash('danger', 'Demasiados intentos fallidos. Espera ' . ($bloqueo - time()) . ' segundos e intenta de nuevo.');
            redirect($volver);
        }
        if ($identificador === '' || $password === '') {
            flash('danger', 'Debes llenar todos los campos.');
            redirect($volver);
        }

        $usuario = $buscar($identificador);
        if (!$usuario || !in_array((int) $usuario['id_tipo'], $tipos, true) || !Usuario::verificarPassword($usuario, $password)) {
            $intentos = Session::get('_login_intentos', 0) + 1;
            Session::put('_login_intentos', $intentos);
            if ($intentos >= self::MAX_INTENTOS) {
                Session::put('_login_bloqueo', time() + self::BLOQUEO_SEGUNDOS);
                Session::put('_login_intentos', 0);
            }
            flash('danger', $errorGenerico);
            redirect($volver);
        }
        if ((int) $usuario['activacion'] !== 1) {
            flash('warning', (int) $usuario['id_tipo'] === Auth::ALUMNO
                ? 'Tu cuenta aún no está activada. Revisa tu correo electrónico y sigue el enlace de activación.'
                : 'Tu cuenta no está activa, acude al Departamento de Vinculación.');
            redirect($volver);
        }

        Session::forget('_login_intentos');
        Session::forget('_login_bloqueo');
        Auth::login($usuario);
        redirect('/');
    }

    public function logout(): void
    {
        $eraAdmin = Auth::isAdmin();
        Auth::logout();
        Session::start();
        flash('success', 'Cerraste sesión correctamente.');
        redirect($eraAdmin ? '/admin/login' : '/login');
    }

    // ----------------------------------------------------------- registro

    public function showRegistro(): void
    {
        $this->view('auth/registro', ['titulo' => 'Crear cuenta'], 'layouts/auth');
    }

    public function registro(): void
    {
        $d = $this->request->only(['nombre', 'usuario', 'correo_usuario', 'dominio', 'password', 'con_password']);
        $d['password'] = (string) ($_POST['password'] ?? '');
        $d['con_password'] = (string) ($_POST['con_password'] ?? '');
        $dominio = in_array($d['dominio'], config('catalogos.dominios_correo'), true) ? $d['dominio'] : '';
        // Si el alumno escribió el correo completo, se respeta; si no, se le agrega el dominio elegido.
        $d['correo'] = str_contains($d['correo_usuario'], '@') ? $d['correo_usuario'] : $d['correo_usuario'] . $dominio;

        $errors = Validator::make($d, [
            'nombre' => 'required|max:100',
            'usuario' => 'required|digits:14',
            'correo' => 'required|email|max:120',
            'password' => 'required|password',
            'con_password' => 'required|same:password',
        ], [
            'nombre' => 'El nombre', 'usuario' => 'El número de control', 'correo' => 'El correo electrónico',
            'password' => 'La contraseña', 'con_password' => 'La confirmación de contraseña',
        ]);
        if (!isset($errors['usuario']) && Usuario::existeUsuario($d['usuario'])) {
            $errors['usuario'] = "El número de control {$d['usuario']} ya está registrado.";
        }
        if (!isset($errors['correo']) && Usuario::existeCorreo($d['correo'])) {
            $errors['correo'] = "El correo {$d['correo']} ya está registrado.";
        }
        $limite = (int) config('app.max_registros');
        if ($limite > 0 && Usuario::contarAlumnos() >= $limite) {
            $errors[] = 'Se alcanzó el límite de registros en el sistema, contacta al Departamento de Vinculación.';
        }
        if ($errors) {
            $this->backWithErrors(array_values($errors), '/registro');
        }

        $token = bin2hex(random_bytes(20));
        $id = Alumno::crearConCuenta([
            'usuario' => $d['usuario'], 'password' => $d['password'], 'nombre' => $d['nombre'],
            'correo' => $d['correo'], 'activacion' => 0, 'token' => $token,
        ]);

        $enlace = absolute_url('activar', ['id' => $id, 'val' => $token]);
        try {
            Mailer::enviar($d['correo'], $d['nombre'], 'Activa tu cuenta',
                '<p>Para terminar tu registro en el sistema de Vinculación, activa tu cuenta con el siguiente botón:</p>'
                . '<p style="text-align:center"><a class="btn" href="' . e($enlace) . '">Activar mi cuenta</a></p>'
                . '<p style="font-size:12px;color:#666">Si el botón no funciona copia este enlace en tu navegador:<br>' . e($enlace) . '</p>');
            flash('success', "¡Registro exitoso! Enviamos un enlace de activación a {$d['correo']}. Revisa también la carpeta de spam.");
        } catch (\RuntimeException $e) {
            flash('warning', 'Tu cuenta se creó, pero no pudimos enviar el correo de activación. Acude al Departamento de Vinculación para activarla.');
        }
        redirect('/login');
    }

    public function activar(): void
    {
        [$ok, $mensaje] = Usuario::activar((int) $this->request->query('id', 0), (string) $this->request->query('val', ''));
        flash($ok ? 'success' : 'danger', $mensaje);
        redirect('/login');
    }

    // ----------------------------------------------------------- recuperar contraseña

    public function showRecuperar(): void
    {
        $this->view('auth/recuperar', ['titulo' => 'Recuperar contraseña'], 'layouts/auth');
    }

    public function recuperar(): void
    {
        $correo = (string) $this->request->input('correo', '');
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->backWithErrors(['Ingresa un correo electrónico válido.'], '/recuperar');
        }
        $usuario = Usuario::findByCorreo($correo);
        if ($usuario && (int) $usuario['activacion'] === 1) {
            $token = Usuario::generarTokenPassword((int) $usuario['id']);
            $enlace = absolute_url('restablecer', ['user_id' => $usuario['id'], 'token' => $token]);
            try {
                Mailer::enviar($correo, $usuario['nombre'], 'Recuperar contraseña',
                    '<p>Recibimos una solicitud para cambiar tu contraseña. Si fuiste tú, usa el siguiente botón:</p>'
                    . '<p style="text-align:center"><a class="btn" href="' . e($enlace) . '">Cambiar contraseña</a></p>'
                    . '<p style="font-size:12px;color:#666">Si no solicitaste el cambio puedes ignorar este mensaje.</p>');
            } catch (\RuntimeException $e) {
                $this->backWithErrors([$e->getMessage()], '/recuperar');
            }
        }
        // Mismo mensaje exista o no el correo, para no revelar qué correos están registrados.
        flash('success', "Si {$correo} está registrado, recibirás un correo con las instrucciones para restablecer tu contraseña.");
        redirect('/login');
    }

    public function showRestablecer(): void
    {
        $id = (int) $this->request->query('user_id', 0);
        $token = (string) $this->request->query('token', '');
        if (!Usuario::tokenPasswordValido($id, $token)) {
            flash('danger', 'El enlace para cambiar la contraseña no es válido o ya fue utilizado.');
            redirect('/recuperar');
        }
        $this->view('auth/restablecer', ['titulo' => 'Nueva contraseña', 'user_id' => $id, 'token' => $token], 'layouts/auth');
    }

    public function restablecer(): void
    {
        $id = (int) $this->request->input('user_id', 0);
        $token = (string) $this->request->input('token', '');
        if (!Usuario::tokenPasswordValido($id, $token)) {
            flash('danger', 'El enlace ha expirado, solicita uno nuevo.');
            redirect('/recuperar');
        }
        $data = ['password' => (string) ($_POST['password'] ?? ''), 'con_password' => (string) ($_POST['con_password'] ?? '')];
        $errors = Validator::make($data, ['password' => 'required|password', 'con_password' => 'required|same:password'],
            ['password' => 'La contraseña', 'con_password' => 'La confirmación']);
        if ($errors) {
            Session::flash('danger', array_values($errors));
            redirect('/restablecer', ['user_id' => $id, 'token' => $token]);
        }
        Usuario::cambiarPassword($id, $data['password']);
        flash('success', 'Tu contraseña fue actualizada. Ya puedes iniciar sesión.');
        $u = Usuario::find($id);
        redirect($u && (int) $u['id_tipo'] !== Auth::ALUMNO ? '/admin/login' : '/login');
    }
}
