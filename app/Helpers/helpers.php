<?php

/**
 * Funciones auxiliares globales.
 */

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;

function base_path(string $path = ''): string
{
    return dirname(__DIR__, 2) . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function storage_path(string $path = ''): string
{
    return base_path('storage' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
}

function resource_path(string $path = ''): string
{
    return base_path('resources' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
}

/** Lee una variable de entorno (.env) con valor por defecto. */
function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null) {
        return $default;
    }
    return match (strtolower((string) $value)) {
        'true' => true,
        'false' => false,
        'null' => null,
        default => $value,
    };
}

/** Obtiene un valor de configuración con notación de punto: config('app.name'). */
function config(string $key, mixed $default = null): mixed
{
    static $cache = [];
    [$file, $rest] = array_pad(explode('.', $key, 2), 2, null);
    if (!array_key_exists($file, $cache)) {
        $path = base_path("config/{$file}.php");
        $cache[$file] = is_file($path) ? require $path : [];
    }
    $value = $cache[$file];
    if ($rest === null) {
        return $value;
    }
    foreach (explode('.', $rest) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    return $value;
}

/** Ruta base de la aplicación (soporta instalarla en una subcarpeta). */
function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $configured = rtrim((string) config('app.url', ''), '/');
        if ($configured !== '') {
            $base = (string) parse_url($configured, PHP_URL_PATH);
        } else {
            $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
            $base = rtrim($script, '/');
            // Si el sitio se sirve desde la raíz del proyecto (.htaccess redirige a /public),
            // las URLs visibles no llevan "/public".
            $uri = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
            if (str_ends_with($base, '/public') && !str_starts_with($uri, $base . '/') && $uri !== $base) {
                $base = substr($base, 0, -strlen('/public'));
            }
        }
        $base = rtrim($base, '/');
    }
    return $base;
}

function url(string $path = '', array $query = []): string
{
    $url = base_url() . '/' . ltrim($path, '/');
    if ($query) {
        $url .= '?' . http_build_query($query);
    }
    return $url;
}

/** URL absoluta (para enlaces en correos). */
function absolute_url(string $path = '', array $query = []): string
{
    $configured = rtrim((string) config('app.url', ''), '/');
    if ($configured !== '') {
        $origin = preg_replace('#^(https?://[^/]+).*$#', '$1', $configured);
    } else {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $origin = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
    return $origin . url($path, $query);
}

function asset(string $path): string
{
    $file = base_path('public/assets/' . ltrim($path, '/'));
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . ltrim($path, '/')) . $version;
}

/** Escapa texto para HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path, array $query = []): never
{
    $target = preg_match('#^https?://#', $path) ? $path : url($path, $query);
    header('Location: ' . $target);
    exit;
}

function back(): never
{
    $ref = $_SERVER['HTTP_REFERER'] ?? url('/');
    header('Location: ' . $ref);
    exit;
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Valor anterior de un campo (tras un error de validación) o el valor por defecto. */
function old(string $key, mixed $default = ''): string
{
    $old = Session::get('_old_input', []);
    return (string) ($old[$key] ?? $default ?? '');
}

function flash(string $type, string $message): void
{
    Session::flash($type, $message);
}

function auth(): ?array
{
    return Auth::user();
}

function selected(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? 'selected' : '';
}

function checked(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? 'checked' : '';
}

/** Nombre del mes en español. */
function mes_es(int $mes): string
{
    return [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
        'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'][$mes] ?? '';
}

/** Formatea una fecha en español. Formatos: 'larga' (lunes, 5 de enero de 2026), 'media' (5 de enero de 2026), 'corta' (05/01/2026). */
function fecha_es(?string $fecha, string $formato = 'media'): string
{
    if (!$fecha || str_starts_with($fecha, '0000')) {
        return '—';
    }
    $ts = strtotime($fecha);
    if ($ts === false) {
        return (string) $fecha;
    }
    $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    $d = (int) date('j', $ts);
    $m = mes_es((int) date('n', $ts));
    $y = date('Y', $ts);
    return match ($formato) {
        'larga' => $dias[(int) date('w', $ts)] . ", {$d} de {$m} de {$y}",
        'corta' => date('d/m/Y', $ts),
        'mes-dia' => "{$m} {$d} de {$y}",
        default => sprintf('%02d de %s de %s', $d, $m, $y),
    };
}

function nombre_completo(array $a): string
{
    return trim(preg_replace('/\s+/', ' ', ($a['nombre'] ?? '') . ' ' . ($a['apellidoP'] ?? '') . ' ' . ($a['apellidoM'] ?? '')));
}

/** Badge Bootstrap para el estatus de un informe. */
function badge_estatus(?string $estatus): string
{
    $estatus = $estatus ?: 'En Revision';
    $map = [
        'Correcto' => ['success', 'Correcto', 'bi-check-circle'],
        'En Revision' => ['warning', 'En revisión', 'bi-hourglass-split'],
        'Incorrecto' => ['danger', 'Incorrecto', 'bi-x-circle'],
    ];
    [$color, $texto, $icono] = $map[$estatus] ?? ['secondary', $estatus, 'bi-question-circle'];
    return "<span class=\"badge rounded-pill text-bg-{$color}\"><i class=\"bi {$icono} me-1\"></i>{$texto}</span>";
}

/** Convierte texto UTF-8 a la codificación que usa FPDF. */
function pdf_text(?string $texto): string
{
    return (string) iconv('UTF-8', 'windows-1252//TRANSLIT', (string) $texto);
}

/** Secciones de vista: <?php push('scripts') ?> ... <?php endpush() ?> */
function push(string $section): void
{
    \App\Core\View::start($section);
}

function endpush(): void
{
    \App\Core\View::end();
}

/**
 * Campo de formulario (input) con etiqueta, envuelto en una columna de Bootstrap.
 *   campo('telefono', 'Teléfono', $valor, ['type' => 'tel', 'maxlength' => 10], 'col-md-4')
 */
function campo(string $name, string $label, mixed $value = '', array $attrs = [], string $col = 'col-md-6', bool $required = true, ?string $ayuda = null): string
{
    $attrs += ['type' => 'text', 'class' => 'form-control', 'id' => $name];
    $html = '';
    foreach ($attrs as $k => $v) {
        if ($v === true) {
            $html .= ' ' . $k;
        } elseif ($v !== false && $v !== null) {
            $html .= ' ' . $k . '="' . e($v) . '"';
        }
    }
    $req = $required ? ' required' : '';
    $star = $required ? ' <span class="req">*</span>' : '';
    $help = $ayuda ? '<div class="form-text">' . e($ayuda) . '</div>' : '';
    return "<div class=\"{$col}\"><label class=\"form-label\" for=\"" . e($attrs['id']) . "\">" . e($label) . "{$star}</label>"
        . "<input name=\"" . e($name) . "\" value=\"" . e(old($name, $value)) . "\"{$html}{$req}>{$help}</div>";
}

/** Campo select con opciones (lista simple o asociativa valor => texto). */
function campo_select(string $name, string $label, array $options, mixed $value = '', string $col = 'col-md-6', bool $required = true, array $attrs = []): string
{
    $current = old($name, $value);
    $assoc = array_keys($options) !== range(0, count($options) - 1);
    $opts = '<option value="">Selecciona…</option>';
    foreach ($options as $k => $text) {
        $val = $assoc ? $k : $text;
        $opts .= '<option value="' . e($val) . '" ' . selected($current, $val) . '>' . e($text) . '</option>';
    }
    $extra = '';
    foreach ($attrs as $k => $v) {
        $extra .= ' ' . $k . '="' . e($v) . '"';
    }
    $req = $required ? ' required' : '';
    $star = $required ? ' <span class="req">*</span>' : '';
    return "<div class=\"{$col}\"><label class=\"form-label\" for=\"" . e($name) . "\">" . e($label) . "{$star}</label>"
        . "<select class=\"form-select\" name=\"" . e($name) . "\" id=\"" . e($name) . "\"{$req}{$extra}>{$opts}</select></div>";
}

/** Migas de pan del encabezado: migas(['Empresas' => 'empresas', 'Editar' => null]) */
function migas(array $migas): void
{
    \App\Core\View::share('migas', $migas);
}
