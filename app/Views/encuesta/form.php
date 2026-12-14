<?php
use App\Models\Encuesta;

$a = $alumno;
$c = config('catalogos');
$generoDefault = ['Masculino' => 'Hombre', 'Femenino' => 'Mujer'][$a['Sexo'] ?? ''] ?? '';

/** Pregunta con número + contenido. */
$q = function (int $num, string $titulo, string $contenido, bool $req = true) {
    return '<div class="pregunta"><div class="titulo"><span class="num">' . $num . '.</span>' . e($titulo)
        . ($req ? ' <span class="req text-brand">*</span>' : '') . '</div>' . $contenido . '</div>';
};
$radios = function (string $name, array $opciones, string $actual) {
    $html = '<div class="d-flex flex-wrap gap-3">';
    foreach ($opciones as $valor => $texto) {
        $id = $name . '_' . md5((string) $valor);
        $html .= '<div class="form-check"><input class="form-check-input" type="radio" name="' . e($name) . '" id="' . $id . '" value="' . e($valor) . '" '
            . checked(old($name, $actual), $valor) . ' required><label class="form-check-label" for="' . $id . '">' . e($texto) . '</label></div>';
    }
    return $html . '</div>';
};
$input = fn (string $name, string $valor = '', array $attrs = []) => '<input class="form-control" style="max-width:420px" name="' . e($name) . '" value="' . e(old($name, $valor)) . '"'
    . implode('', array_map(fn ($k, $v) => ' ' . $k . '="' . e($v) . '"', array_keys($attrs), $attrs)) . '>';
?>

<?php if ($respuesta): ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body text-center p-5">
                    <div class="stat-icon tone-green mx-auto mb-3" style="width:64px;height:64px;font-size:1.8rem"><i class="bi bi-check2-circle"></i></div>
                    <h2 class="h4 fw-bold">¡Gracias por contestar la encuesta!</h2>
                    <p class="text-muted mb-4">Tus respuestas se registraron el <?= fecha_es($respuesta['horaFin'], 'larga') ?>.</p>
                    <dl class="dl-grid text-start small mx-auto" style="max-width:480px">
                        <dt>Nombre</dt><dd><?= e("{$respuesta['nombre']} {$respuesta['apellidoP']} {$respuesta['apellidoM']}") ?></dd>
                        <dt>CURP</dt><dd><?= e($respuesta['curp']) ?></dd>
                        <dt>Carrera</dt><dd><?= e($respuesta['carrera']) ?></dd>
                        <dt>Actividad</dt><dd><?= e($respuesta['pregunta17']) ?></dd>
                        <dt>Contacto</dt><dd><?= e($respuesta['celular']) ?> · <?= e($respuesta['correo']) ?></dd>
                    </dl>
                    <p class="small text-muted mt-4 mb-0">Si necesitas corregir algún dato, acude al Departamento de Vinculación.</p>
                </div>
            </div>
        </div>
    </div>
    <?php return; ?>
<?php endif ?>

<form method="post" action="<?= url('encuesta') ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="horaInicio" value="<?= e(old('horaInicio', $inicio)) ?>">
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="card mb-3 border-0 text-white" style="background: linear-gradient(120deg, var(--brand-dark), var(--brand));">
                <div class="card-body p-4">
                    <div class="small opacity-75">Directorio de Egresados · Encuesta de Salida · Guerrero</div>
                    <h2 class="h4 fw-bold mb-1">Encuesta de egresados</h2>
                    <div class="small opacity-75">Llenamos previamente algunos datos con tu información; revísalos. Los campos con <span class="text-accent">*</span> son obligatorios.</div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-person-vcard me-2 text-brand"></i>Datos generales</div>
                <div class="card-body py-1">
                    <?= $q(1, 'Plantel', $radios('plantel', ['CBTIS' => 'CBTis', 'CETIS' => 'CETis'], 'CBTIS')) ?>
                    <?= $q(2, 'Número de plantel', $input('No_plantel', '134', ['type' => 'number', 'min' => 1, 'required' => 'required'])) ?>
                    <?= $q(3, 'Grupo', $input('grupo', trim(($a['semestre'] ?? '') . ($a['grupo'] ?? '')), ['maxlength' => 10, 'placeholder' => 'Ej. 6A', 'required' => 'required'])) ?>
                    <?= $q(4, 'Apellido paterno', $input('apellidoP', $a['apellidoP'] ?? '', ['maxlength' => 60, 'required' => 'required'])) ?>
                    <?= $q(5, 'Apellido materno', $input('apellidoM', $a['apellidoM'] ?? '', ['maxlength' => 60, 'required' => 'required'])) ?>
                    <?= $q(6, 'Nombre(s)', $input('nombre', $a['nombre'] ?? '', ['maxlength' => 80, 'required' => 'required'])) ?>
                    <?= $q(7, 'Número de control', $input('noControl', $usuario['usuario'], ['maxlength' => 14, 'inputmode' => 'numeric', 'required' => 'required'])) ?>
                    <?= $q(8, 'Género', $radios('genero', ['Mujer' => 'Mujer', 'Hombre' => 'Hombre'], $generoDefault)) ?>
                    <?= $q(9, 'CURP', $input('curp', '', ['maxlength' => 18, 'style' => 'max-width:420px;text-transform:uppercase', 'placeholder' => '18 caracteres', 'required' => 'required'])) ?>
                    <?= $q(10, 'Carrera técnica', '<select class="form-select" style="max-width:420px" name="carrera" required><option value="">Selecciona…</option>'
                        . implode('', array_map(fn ($esp) => '<option ' . selected(old('carrera', $a['especialidad'] ?? ''), $esp) . '>' . e($esp) . '</option>', $c['especialidades'])) . '</select>') ?>
                    <?= $q(11, 'Turno', $radios('turno', array_combine($c['turnos'], $c['turnos']), $a['turno'] ?? '')) ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-telephone me-2 text-brand"></i>Datos de contacto</div>
                <div class="card-body py-1">
                    <?= $q(12, 'Clave lada', $input('claveLada', '747', ['maxlength' => 3, 'inputmode' => 'numeric', 'required' => 'required'])) ?>
                    <?= $q(13, 'Teléfono de contacto fijo 1', $input('fijo', '', ['maxlength' => 10, 'inputmode' => 'numeric', 'required' => 'required'])) ?>
                    <?= $q(14, 'Teléfono de contacto fijo 2', $input('fijo2', '', ['maxlength' => 10, 'inputmode' => 'numeric']), false) ?>
                    <?= $q(15, 'Teléfono móvil (celular)', $input('celular', $a['telefono'] ?? '', ['maxlength' => 10, 'inputmode' => 'numeric', 'required' => 'required'])) ?>
                    <?= $q(16, 'Correo electrónico 1', $input('correo', $usuario['correo'], ['type' => 'email', 'maxlength' => 120, 'required' => 'required'])) ?>
                    <?= $q(17, 'Correo electrónico 2', $input('correo2', '', ['type' => 'email', 'maxlength' => 120]), false) ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-chat-square-text me-2 text-brand"></i>Tu opinión</div>
                <div class="card-body py-1">
                    <?php
                    $actividades = array_combine(Encuesta::ACTIVIDADES, Encuesta::ACTIVIDADES) + ['Otra' => 'Otra (especifica)'];
                    echo $q(18, '¿A qué actividad piensas dedicarte después de concluir tus estudios de bachillerato?',
                        $radios('pregunta17', $actividades, '') .
                        '<input class="form-control mt-2" style="max-width:420px" name="pregunta17_otra" id="pregunta17_otra" maxlength="140" placeholder="Especifica tu actividad" value="' . e(old('pregunta17_otra')) . '">');
                    $num = 19;
                    foreach (Encuesta::SATISFACCION as $n => $texto) {
                        $opts = '<div class="escala">';
                        foreach (Encuesta::ESCALA as $valor => $etiqueta) {
                            $id = "p{$n}_{$valor}";
                            $opts .= '<input type="radio" class="btn-check" name="pregunta' . $n . '" id="' . $id . '" value="' . $valor . '" ' . checked(old("pregunta{$n}"), $valor) . ' required>'
                                . '<label class="btn btn-outline-primary btn-sm" for="' . $id . '">' . $valor . ' · ' . $etiqueta . '</label>';
                        }
                        echo $q($num++, "¿Qué tan satisfecho estás con {$texto}?", $opts . '</div>');
                    }
                    ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pregunta27" id="pregunta27" value="Acepto" <?= checked(old('pregunta27'), 'Acepto') ?> required>
                        <label class="form-check-label small" for="pregunta27">
                            <strong>28.</strong> Autorizo la solicitud y captura de datos personales, así como el contacto por medio del correo electrónico y
                            del teléfono con fines estadísticos, científicos e institucionales. <span class="text-brand">*</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="text-end mb-4">
                <button class="btn btn-primary btn-lg px-5"><i class="bi bi-send me-2"></i>Enviar encuesta</button>
            </div>
        </div>
    </div>
</form>

<?php push('scripts') ?>
<script>
(function () {
    const otra = document.getElementById('pregunta17_otra');
    const sync = () => {
        const sel = document.querySelector('input[name="pregunta17"]:checked');
        const show = sel && sel.value === 'Otra';
        otra.classList.toggle('d-none', !show);
        otra.required = !!show;
    };
    document.querySelectorAll('input[name="pregunta17"]').forEach((r) => r.addEventListener('change', sync));
    sync();
})();
</script>
<?php endpush() ?>
