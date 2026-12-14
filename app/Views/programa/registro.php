<?php
/** @var \App\Models\Programa $p */
$c = config('catalogos');
$r = $registro ?? [];
$modoAdmin = $modoAdmin ?? false;
$modoAdmin && migas([$p->nombre => "{$p->slug}/alumnos", 'Editar registro' => null]);
$soloLectura = $bloqueado && !$modoAdmin;
?>
<?php if (!$datosCompletos): ?>
    <div class="card"><div class="empty-state">
        <i class="bi bi-person-vcard"></i>
        <p class="mb-3">Antes de registrarte en <?= e($p->nombre) ?> necesitas capturar tus datos personales.</p>
        <a href="<?= url('mis-datos') ?>" class="btn btn-primary">Capturar mis datos</a>
    </div></div>
    <?php return; ?>
<?php endif ?>

<div class="row g-3">
    <div class="col-xl-4 order-xl-2">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-calendar-event me-2 text-brand"></i>Periodo</div>
            <div class="card-body small">
                <dl class="dl-grid mb-0">
                    <dt>Inicio</dt><dd><?= fecha_es($fechas['fecha_inicio'], 'larga') ?></dd>
                    <dt>Término</dt><dd><?= fecha_es($fechas['fecha_termino'], 'larga') ?></dd>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-person me-2 text-brand"></i>Alumno</div>
            <div class="card-body small">
                <div class="fw-semibold mb-1"><?= e(nombre_completo($alumno)) ?></div>
                <dl class="dl-grid mb-0">
                    <dt>No. control</dt><dd><?= e($alumno['Matricula']) ?></dd>
                    <dt>Especialidad</dt><dd><?= e($alumno['especialidad']) ?></dd>
                    <dt>Grupo</dt><dd><?= e($alumno['semestre']) ?>° "<?= e($alumno['grupo']) ?>" · <?= e($alumno['turno']) ?></dd>
                    <dt>Teléfono</dt><dd><?= e($alumno['telefono']) ?></dd>
                </dl>
                <?php if (!$modoAdmin): ?><a href="<?= url('mis-datos') ?>" class="small d-inline-block mt-2">Corregir mis datos</a><?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <?php if ($inscrito && !$modoAdmin): ?>
            <div class="alert alert-success d-flex gap-2"><i class="bi bi-patch-check-fill mt-1"></i>
                <div class="small"><strong>Ya estás registrado en <?= e($p->nombre) ?>.</strong>
                    <?= $soloLectura ? 'Como ya entregaste informes, tu registro no se puede modificar; si necesitas un cambio acude al Departamento de Vinculación.' : 'Puedes corregir los datos mientras no entregues tu primer informe.' ?>
                    <a href="<?= url("{$p->slug}/informes") ?>" class="alert-link ms-1">Ir a mis informes →</a></div>
            </div>
        <?php endif ?>

        <form method="post" action="<?= e($accion) ?>" class="card" novalidate>
            <?= csrf_field() ?>
            <fieldset <?= $soloLectura ? 'disabled' : '' ?>>
            <div class="card-header"><?= $modoAdmin ? 'Registro de ' . e(nombre_completo($alumno)) : 'Datos del registro' ?></div>
            <div class="card-body">
                <div class="card-section-title"><i class="bi bi-buildings"></i>Empresa o dependencia</div>
                <?php if (!$empresas): ?>
                    <div class="alert alert-warning small">Aún no hay empresas con convenio. <?php if (!$modoAdmin): ?>Puedes <a href="<?= url('mi-empresa') ?>">proponer una empresa</a>.<?php endif ?></div>
                <?php endif ?>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="id_convenio">Empresa con convenio <span class="req">*</span></label>
                        <select class="form-select" id="id_convenio" name="id_convenio" required>
                            <option value="">Selecciona la empresa…</option>
                            <?php foreach ($empresas as $em): ?>
                                <option value="<?= (int) $em['id_empresa'] ?>" <?= selected(old('id_convenio', $r['id_convenio'] ?? ''), $em['id_empresa']) ?>
                                    data-correo="<?= e($em['correo']) ?>" data-telefono="<?= e($em['telefono']) ?>" data-sector="<?= e($em['sector']) ?>"
                                    data-titular="<?= e(trim($em['grado'] . ' ' . $em['nombre_encargado'])) ?>"><?= e($em['nombre_empresa']) ?></option>
                            <?php endforeach ?>
                        </select>
                        <?php if (!$modoAdmin): ?><div class="form-text">¿No aparece tu empresa? <a href="<?= url('mi-empresa') ?>">Regístrala aquí</a> para que Vinculación genere el convenio.</div><?php endif ?>
                    </div>
                    <div class="col-12">
                        <div id="empresaInfo" class="bg-brand-light rounded-3 p-3 small d-none">
                            <div class="row g-2">
                                <div class="col-md-6"><span class="text-muted">Titular:</span> <span data-f="titular"></span></div>
                                <div class="col-md-6"><span class="text-muted">Sector:</span> <span data-f="sector"></span></div>
                                <div class="col-md-6"><span class="text-muted">Correo:</span> <span data-f="correo"></span></div>
                                <div class="col-md-6"><span class="text-muted">Teléfono:</span> <span data-f="telefono"></span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-section-title"><i class="bi bi-person-check"></i>Persona responsable (a quien va dirigida la carta de presentación)</div>
                <div class="row g-3">
                    <?= campo_select('grado_tutor', 'Grado', $c['grados'], $r['grado_tutor'] ?? '', 'col-md-3') ?>
                    <?= campo('nombre_tutor', 'Nombre completo', $r['nombre_tutor'] ?? '', ['maxlength' => 120], 'col-md-9') ?>
                    <?= campo('cargo_tutor', 'Cargo', $r['cargo_tutor'] ?? '', ['maxlength' => 80, 'list' => 'cargosTutor'], 'col-md-6') ?>
                    <datalist id="cargosTutor"><?php foreach ($c['cargos'] as $cg): ?><option value="<?= e($cg) ?>"><?php endforeach ?></datalist>
                    <?= campo('area', 'Área o departamento donde estarás', $r['area'] ?? '', ['maxlength' => 120], 'col-md-6') ?>
                </div>
            </div>
            <?php if (!$soloLectura): ?>
                <div class="card-footer bg-transparent d-flex gap-2 justify-content-end py-3">
                    <?php if ($modoAdmin): ?><a href="<?= url("{$p->slug}/alumnos") ?>" class="btn btn-light">Cancelar</a><?php endif ?>
                    <button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i><?= $inscrito ? 'Guardar cambios' : 'Registrarme' ?></button>
                </div>
            <?php endif ?>
            </fieldset>
        </form>
    </div>
</div>

<?php push('scripts') ?>
<script>
(function () {
    const sel = document.getElementById('id_convenio');
    const box = document.getElementById('empresaInfo');
    if (!sel) return;
    const pintar = () => {
        const o = sel.selectedOptions[0];
        if (!o || !o.value) { box.classList.add('d-none'); return; }
        box.querySelectorAll('[data-f]').forEach((el) => el.textContent = o.dataset[el.dataset.f] || '—');
        box.classList.remove('d-none');
    };
    sel.addEventListener('change', pintar);
    pintar();
})();
</script>
<?php endpush() ?>
