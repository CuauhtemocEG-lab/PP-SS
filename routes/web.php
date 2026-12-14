<?php

/**
 * Rutas web.  $router->get|post(ruta, [Controlador, método], [middleware], [valores por defecto])
 *
 * Middleware: guest · auth · alumno · admin (Vinculación + Servicio Social) · vinculacion (solo Vinculación)
 * Todas las peticiones POST validan automáticamente el token CSRF.
 */

use App\Controllers\AlumnoController;
use App\Controllers\AuthController;
use App\Controllers\ConvenioController;
use App\Controllers\CorreoController;
use App\Controllers\CuentaController;
use App\Controllers\DashboardController;
use App\Controllers\EmpresaController;
use App\Controllers\EncuestaController;
use App\Controllers\EstadisticaController;
use App\Controllers\FormatoController;
use App\Controllers\MiEmpresaController;
use App\Controllers\MiProgramaController;
use App\Controllers\PerfilController;
use App\Controllers\ProgramaController;
use App\Controllers\ReporteController;
use App\Controllers\UsuarioController;

/** @var \App\Core\Router $router */

// ---------------------------------------------------------------- Acceso (sin sesión)
$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/admin/login', [AuthController::class, 'showAdminLogin'], ['guest']);
$router->post('/admin/login', [AuthController::class, 'adminLogin'], ['guest']);
$router->get('/registro', [AuthController::class, 'showRegistro'], ['guest']);
$router->post('/registro', [AuthController::class, 'registro'], ['guest']);
$router->get('/activar', [AuthController::class, 'activar']);
$router->get('/recuperar', [AuthController::class, 'showRecuperar'], ['guest']);
$router->post('/recuperar', [AuthController::class, 'recuperar'], ['guest']);
$router->get('/restablecer', [AuthController::class, 'showRestablecer']);
$router->post('/restablecer', [AuthController::class, 'restablecer']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

// ---------------------------------------------------------------- Común
$router->get('/', [DashboardController::class, 'index'], ['auth']);
$router->get('/guia-encuesta', [DashboardController::class, 'guia'], ['auth']);
$router->post('/cuenta/password', [CuentaController::class, 'cambiarPassword'], ['auth']);

// ---------------------------------------------------------------- Portal del alumno
$router->get('/mis-datos', [PerfilController::class, 'show'], ['auth', 'alumno']);
$router->post('/mis-datos', [PerfilController::class, 'update'], ['auth', 'alumno']);
$router->get('/mi-empresa', [MiEmpresaController::class, 'show'], ['auth', 'alumno']);
$router->post('/mi-empresa', [MiEmpresaController::class, 'save'], ['auth', 'alumno']);
$router->get('/encuesta', [EncuestaController::class, 'show'], ['auth', 'alumno']);
$router->post('/encuesta', [EncuestaController::class, 'save'], ['auth', 'alumno']);

foreach (['practicas' => 'pp', 'servicio' => 'ss'] as $slug => $tipo) {
    $def = ['programa' => $tipo];
    $al = ['auth', 'alumno'];
    $router->get("/{$slug}/registro", [MiProgramaController::class, 'registro'], $al, $def);
    $router->post("/{$slug}/registro", [MiProgramaController::class, 'guardarRegistro'], $al, $def);
    $router->get("/{$slug}/informes", [MiProgramaController::class, 'informes'], $al, $def);
    $router->post("/{$slug}/mis-informes/{n}", [MiProgramaController::class, 'subirInforme'], $al, $def);
    $router->post("/{$slug}/mis-informes/{n}/eliminar", [MiProgramaController::class, 'eliminarInforme'], $al, $def);
    $router->get("/{$slug}/mis-informes/{n}/ver", [MiProgramaController::class, 'verInforme'], $al, $def);
}

// ---------------------------------------------------------------- Administración (Vinculación y Servicio Social)
$admin = ['auth', 'admin'];
$router->post('/cuenta/administradores', [CuentaController::class, 'agregarAdmin'], $admin);

$router->get('/usuarios', [UsuarioController::class, 'index'], $admin);
$router->post('/usuarios', [UsuarioController::class, 'store'], $admin);
$router->get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'], $admin);
$router->post('/usuarios/{usuario}/editar', [UsuarioController::class, 'update'], $admin);
$router->post('/usuarios/{usuario}/eliminar', [UsuarioController::class, 'destroy'], $admin);

$router->get('/alumnos', [AlumnoController::class, 'index'], $admin);
$router->get('/alumnos/{matricula}/editar', [AlumnoController::class, 'edit'], $admin);
$router->post('/alumnos/{matricula}/editar', [AlumnoController::class, 'update'], $admin);

$router->post('/correo', [CorreoController::class, 'enviar'], $admin);
$router->get('/formatos', [FormatoController::class, 'index'], $admin);
$router->post('/formatos/{campo}', [FormatoController::class, 'subir'], $admin);
$router->get('/formatos/{campo}/descargar', [FormatoController::class, 'descargar'], $admin);
$router->get('/estadisticas', [EstadisticaController::class, 'index'], $admin);
$router->get('/reportes/egresados.xlsx', [ReporteController::class, 'egresados'], $admin);
$router->get('/reportes/{nombre}', [ReporteController::class, 'pdf'], $admin);

// Prácticas → solo Vinculación · Servicio Social → ambos administradores
foreach (['practicas' => ['pp', ['auth', 'vinculacion']], 'servicio' => ['ss', $admin]] as $slug => [$tipo, $mw]) {
    $def = ['programa' => $tipo];
    $router->get("/{$slug}/fechas", [ProgramaController::class, 'fechas'], $mw, $def);
    $router->post("/{$slug}/fechas", [ProgramaController::class, 'guardarFechas'], $mw, $def);
    $router->get("/{$slug}/alumnos", [ProgramaController::class, 'alumnos'], $mw, $def);
    $router->get("/{$slug}/alumnos/{matricula}/editar", [ProgramaController::class, 'editar'], $mw, $def);
    $router->post("/{$slug}/alumnos/{matricula}/editar", [ProgramaController::class, 'actualizar'], $mw, $def);
    $router->post("/{$slug}/alumnos/{matricula}/baja", [ProgramaController::class, 'reiniciar'], $mw, $def);
    $router->get("/{$slug}/alumnos/{matricula}/carta", [ProgramaController::class, 'carta'], $mw, $def);
    $router->get("/{$slug}/alumnos/{matricula}/liberacion", [ProgramaController::class, 'liberacion'], $mw, $def);
    $router->get("/{$slug}/revision", [ProgramaController::class, 'informes'], $mw, $def);
    $router->get("/{$slug}/informes/{matricula}/{n}", [ProgramaController::class, 'verInforme'], $mw, $def);
    $router->get("/{$slug}/informes/{matricula}/{n}/archivo", [ProgramaController::class, 'archivoInforme'], $mw, $def);
    $router->post("/{$slug}/informes/{matricula}/{n}", [ProgramaController::class, 'estatus'], $mw, $def);
}

// ---------------------------------------------------------------- Solo Vinculación
$vin = ['auth', 'vinculacion'];
$router->get('/empresas', [EmpresaController::class, 'index'], $vin);
$router->get('/empresas/nueva', [EmpresaController::class, 'create'], $vin);
$router->post('/empresas/nueva', [EmpresaController::class, 'store'], $vin);
$router->post('/empresas/rapida', [EmpresaController::class, 'quickStore'], $vin);
$router->get('/empresas/{id}/editar', [EmpresaController::class, 'edit'], $vin);
$router->post('/empresas/{id}/editar', [EmpresaController::class, 'update'], $vin);
$router->post('/empresas/{id}/eliminar', [EmpresaController::class, 'destroy'], $vin);
$router->get('/empresas/{id}/sat', [EmpresaController::class, 'sat'], $vin);
$router->get('/empresas/{id}/convenio', [ConvenioController::class, 'form'], $vin);
$router->post('/empresas/{id}/convenio', [ConvenioController::class, 'save'], $vin);
$router->get('/convenios', [ConvenioController::class, 'index'], $vin);
$router->post('/convenios/{id}/eliminar', [ConvenioController::class, 'destroy'], $vin);
$router->get('/convenios/{id}/documento', [ConvenioController::class, 'documento'], $vin);
