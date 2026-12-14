<?php
$step = function (bool $done, string $titulo, string $detalle, ?string $href = null, string $accion = 'Ir', bool $warn = false) {
    $cls = $done ? 'done' : ($warn ? 'warn' : 'todo');
    $icon = $done ? 'bi-check-lg' : ($warn ? 'bi-hourglass-split' : 'bi-circle');
    $btn = $href ? '<a href="' . e(url($href)) . '" class="btn btn-sm ' . ($done ? 'btn-light border' : 'btn-primary') . ' ms-auto flex-shrink-0">' . e($accion) . '</a>' : '';
    return "<li><span class=\"step-dot {$cls}\"><i class=\"bi {$icon}\"></i></span><div><div class=\"fw-semibold\">" . e($titulo) . '</div><div class="small text-muted">' . $detalle . "</div></div>{$btn}</li>";
};
$conConvenio = $empresa && !empty(\App\Models\Empresa::find((int) $empresa['id_empresa'])['id_convenio']);
?>
<div class="card mb-4 border-0 text-white" style="background: linear-gradient(120deg, var(--brand-dark), var(--brand));">
    <div class="card-body p-4 d-flex flex-wrap align-items-center gap-3">
        <div>
            <div class="small opacity-75">Hola,</div>
            <h2 class="h4 fw-bold mb-1"><?= e($alumno && $alumno['nombre'] ? nombre_completo($alumno) : auth()['nombre']) ?></h2>
            <div class="small opacity-75">No. de control <?= e(auth()['usuario']) ?><?= $datosCompletos ? ' · ' . e($alumno['especialidad']) . ' · ' . e($alumno['semestre']) . '° "' . e($alumno['grupo']) . '"' : '' ?></div>
        </div>
        <?php if (!$datosCompletos): ?>
            <a href="<?= url('mis-datos') ?>" class="btn btn-accent ms-auto"><i class="bi bi-pencil-square me-1"></i>Completar mis datos</a>
        <?php endif ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Primeros pasos</div>
            <div class="card-body pt-1">
                <ul class="step-list">
                    <?= $step($datosCompletos, 'Captura tus datos personales', 'Nombre, teléfono, domicilio, especialidad y grupo.', 'mis-datos', $datosCompletos ? 'Ver' : 'Capturar') ?>
                    <?= $step((bool) $empresa, 'Registra la empresa (opcional)', $empresa
                        ? e($empresa['nombre_empresa']) . ($conConvenio ? ' · <span class="text-success">con convenio</span>' : ' · <span class="text-warning">en espera de convenio</span>')
                        : 'Solo si tu empresa aún no tiene convenio con el plantel.', 'mi-empresa', $empresa ? 'Ver' : 'Registrar', (bool) $empresa && !$conConvenio) ?>
                    <?= $step(!empty($encuesta), 'Contesta la encuesta de egresados', $encuesta ? 'Contestada el ' . fecha_es($encuesta['horaFin']) : 'Directorio de egresados y encuesta de salida.', 'encuesta', $encuesta ? 'Ver' : 'Contestar') ?>
                </ul>
            </div>
        </div>
    </div>

    <?php foreach ($programas as $tipo => $info):
        /** @var \App\Models\Programa $p */
        $p = $info['programa']; $r = $info['registro']; ?>
        <div class="col-lg-6 <?= $tipo === 'ss' ? 'col-xl-6' : '' ?>">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center">
                    <span><i class="bi <?= $p->icono ?> me-2 text-brand"></i><?= e($p->nombre) ?></span>
                    <?= $info['inscrito'] ? '<span class="badge text-bg-success ms-auto">Inscrito</span>' : '<span class="badge text-bg-light border ms-auto">Sin registro</span>' ?>
                </div>
                <div class="card-body">
                    <?php if ($info['inscrito']): ?>
                        <dl class="dl-grid small mb-3">
                            <dt>Empresa</dt><dd><?= e($r['nombre_empresa']) ?></dd>
                            <dt>Responsable</dt><dd><?= e(trim($r['grado_tutor'] . ' ' . $r['nombre_tutor'])) ?></dd>
                            <dt>Periodo</dt><dd><?= fecha_es($info['fechas']['fecha_inicio']) ?> al <?= fecha_es($info['fechas']['fecha_termino']) ?></dd>
                        </dl>
                        <div class="list-group list-group-flush border rounded-3 mb-3">
                            <?php foreach ($p->rangoInformes() as $n): ?>
                                <div class="list-group-item d-flex align-items-center small">
                                    <span><?= e($p->nombreInforme($n)) ?></span>
                                    <span class="ms-auto">
                                        <?php if (!empty($r["informe_{$n}"])): ?>
                                            <?= badge_estatus($r["statusInforme{$n}"] ?? null) ?>
                                        <?php elseif ($p->informeDisponible($n, $info['fechas'])): ?>
                                            <span class="badge rounded-pill text-bg-light border">Pendiente de entregar</span>
                                        <?php else: ?>
                                            <span class="text-muted">Desde <?= fecha_es($info['fechas']["fecha_informe_{$n}"], 'corta') ?></span>
                                        <?php endif ?>
                                    </span>
                                </div>
                            <?php endforeach ?>
                        </div>
                        <a href="<?= url("{$p->slug}/informes") ?>" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-arrow-up me-1"></i>Entregar informes</a>
                        <a href="<?= url("{$p->slug}/registro") ?>" class="btn btn-light border btn-sm">Ver registro</a>
                    <?php else: ?>
                        <p class="text-muted small">Aún no te registras. Necesitas tener tus datos completos y elegir una empresa con convenio.</p>
                        <a href="<?= url("{$p->slug}/registro") ?>" class="btn btn-primary btn-sm <?= $datosCompletos ? '' : 'disabled' ?>"><i class="bi bi-plus-lg me-1"></i>Registrarme</a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    <?php endforeach ?>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Guía para la encuesta de egresados</div>
            <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-book display-5 text-accent"></i>
                <p class="text-muted small my-3">Consulta la guía rápida antes de contestar la encuesta.</p>
                <a href="<?= url('guia-encuesta') ?>" target="_blank" class="btn btn-outline-primary btn-sm mx-auto"><i class="bi bi-box-arrow-up-right me-1"></i>Abrir guía (PDF)</a>
            </div>
        </div>
    </div>
</div>
