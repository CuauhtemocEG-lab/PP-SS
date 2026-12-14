<?php
/** Formulario completo de empresa. Lo usan Vinculación (alta/edición) y el alumno (Registrar empresa). */
$c = config('catalogos');
$em = $empresa;
$modoAlumno = $modoAlumno ?? false;
$tieneConvenio = !empty($em['id_convenio']);
$soloLectura = $modoAlumno && $tieneConvenio;
$modoAlumno || migas(['Empresas' => 'empresas', ($em ? 'Editar' : 'Nueva') => null]);
?>
<?php if ($modoAlumno): ?>
    <div class="alert <?= $tieneConvenio ? 'alert-success' : 'alert-light border' ?> d-flex gap-2">
        <i class="bi <?= $tieneConvenio ? 'bi-patch-check-fill' : 'bi-info-circle' ?> mt-1"></i>
        <div class="small">
            <?php if ($tieneConvenio): ?>
                <strong>Esta empresa ya tiene convenio con el plantel.</strong> Ya puedes elegirla al registrarte en Prácticas Profesionales o Servicio Social.
            <?php elseif ($em): ?>
                <strong>Tu empresa está registrada.</strong> El Departamento de Vinculación revisará los datos para elaborar el convenio. Puedes corregirlos mientras tanto.
            <?php else: ?>
                Registra aquí la empresa o dependencia donde realizarás tu servicio o prácticas <strong>solo si aún no tiene convenio</strong> con el plantel.
                Revisa primero la lista de empresas disponibles al registrarte.
            <?php endif ?>
        </div>
    </div>
<?php endif ?>

<form method="post" action="<?= e($accion) ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <fieldset <?= $soloLectura ? 'disabled' : '' ?>>
    <div class="card">
        <div class="card-header d-flex align-items-center">
            <span><?= $em ? e($em['nombre_empresa']) : 'Datos de la empresa' ?></span>
            <?php if ($tieneConvenio): ?><span class="badge text-bg-success ms-auto"><i class="bi bi-file-earmark-check me-1"></i>Con convenio</span><?php endif ?>
        </div>
        <div class="card-body">
            <div class="card-section-title"><i class="bi bi-building"></i>Empresa o dependencia</div>
            <div class="row g-3">
                <?= campo('nombre_empresa', 'Nombre de la empresa o dependencia', $em['nombre_empresa'] ?? '', ['maxlength' => 200], 'col-md-8') ?>
                <?= campo('rfc', 'RFC', $em['rfc'] ?? '', ['maxlength' => 13, 'style' => 'text-transform:uppercase'], 'col-md-4') ?>
                <?= campo_select('tipo_org', 'Tipo de organización', $c['tipos_org'], $em['tipo_org'] ?? '', 'col-md-6') ?>
                <?= campo_select('giro_org', 'Giro', $c['giros_org'], $em['giro_org'] ?? '', 'col-md-6') ?>
                <?= campo_select('tamanio_org', 'Tamaño', $c['tamanios_org'], $em['tamanio_org'] ?? '', 'col-md-6') ?>
                <?= campo_select('sector', 'Sector', $c['sectores'], $em['sector'] ?? '', 'col-md-6') ?>
            </div>

            <div class="card-section-title"><i class="bi bi-person-workspace"></i>Titular (firma el convenio)</div>
            <div class="row g-3">
                <?= campo_select('grado', 'Grado académico', $c['grados'], $em['grado'] ?? '', 'col-md-3') ?>
                <?= campo('nombre_encargado', 'Nombre completo', $em['nombre_encargado'] ?? '', ['maxlength' => 120], 'col-md-5') ?>
                <?= campo('cargo', 'Cargo', $em['cargo'] ?? '', ['maxlength' => 80, 'list' => 'cargos'], 'col-md-4') ?>
                <datalist id="cargos"><?php foreach ($c['cargos'] as $cg): ?><option value="<?= e($cg) ?>"><?php endforeach ?></datalist>
                <?= campo('oficio', 'No. de oficio de aceptación', $em['oficio'] ?? '', ['maxlength' => 60], 'col-md-6') ?>
                <?= campo('fecha', 'Fecha del oficio', $em['fecha'] ?? '', ['type' => 'date'], 'col-md-6') ?>
            </div>

            <div class="card-section-title"><i class="bi bi-telephone"></i>Contacto y domicilio</div>
            <div class="row g-3">
                <?= campo('correo', 'Correo electrónico', $em['correo'] ?? '', ['type' => 'email', 'maxlength' => 120], 'col-md-4') ?>
                <?= campo('telefono', 'Teléfono', $em['telefono'] ?? '', ['type' => 'tel', 'maxlength' => 10, 'inputmode' => 'numeric'], 'col-md-4') ?>
                <?= campo('web', 'Página web', $em['web'] ?? '', ['maxlength' => 150, 'placeholder' => 'https://'], 'col-md-4', false) ?>
                <?= campo('domicilio', 'Calle y número', $em['domicilio'] ?? '', ['maxlength' => 150], 'col-md-6') ?>
                <?= campo('colonia', 'Colonia', $em['colonia'] ?? '', ['maxlength' => 80], 'col-md-6') ?>
                <?= campo('ciudad', 'Ciudad', $em['ciudad'] ?? '', ['maxlength' => 80], 'col-md-6') ?>
                <?= campo('cp', 'Código postal', $em['cp'] ?? '', ['maxlength' => 5, 'inputmode' => 'numeric'], 'col-md-6') ?>
            </div>

            <div class="card-section-title"><i class="bi bi-file-earmark-pdf"></i>Constancia de situación fiscal (SAT)</div>
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label" for="sat">Archivo PDF <span class="text-muted fw-normal">(opcional, máx. <?= (int) config('app.max_upload_mb') ?> MB)</span></label>
                    <input type="file" class="form-control" id="sat" name="sat" accept="application/pdf">
                </div>
                <?php if (!empty($em['archivo_sat'])): ?>
                    <div class="col-md-4">
                        <?php if (!$modoAlumno): ?>
                            <a class="btn btn-light border w-100" target="_blank" href="<?= url("empresas/{$em['id_empresa']}/sat") ?>"><i class="bi bi-eye me-1"></i>Ver constancia actual</a>
                        <?php else: ?>
                            <span class="text-success small"><i class="bi bi-check-circle me-1"></i>Constancia cargada</span>
                        <?php endif ?>
                    </div>
                <?php endif ?>
            </div>
        </div>
        <?php if (!$soloLectura): ?>
            <div class="card-footer bg-transparent d-flex gap-2 justify-content-end py-3">
                <?php if (!$modoAlumno): ?><a href="<?= url('empresas') ?>" class="btn btn-light">Cancelar</a><?php endif ?>
                <button class="btn btn-primary px-4" type="submit"><i class="bi bi-check2 me-1"></i>Guardar empresa</button>
            </div>
        <?php endif ?>
    </div>
    </fieldset>
</form>
