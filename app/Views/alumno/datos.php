<?php
/** Formulario de datos del alumno. Lo usan el propio alumno (Mis datos) y el administrador (Editar alumno). */
$c = config('catalogos');
$a = $alumno;
$modoAdmin = $modoAdmin ?? false;
$modoAdmin && migas(['Alumnos' => 'alumnos', 'Editar' => null]);
?>
<form method="post" action="<?= e($accion) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <span>Datos personales y escolares</span>
                    <span class="badge text-bg-light border ms-auto">No. de control: <?= e($a['Matricula'] ?? auth()['usuario']) ?></span>
                </div>
                <div class="card-body">
                    <div class="card-section-title"><i class="bi bi-person"></i>Datos personales</div>
                    <div class="row g-3">
                        <?= campo('nombre', 'Nombre(s)', $a['nombre'] ?? '', ['maxlength' => 60, 'autocomplete' => 'given-name'], 'col-md-4') ?>
                        <?= campo('apellidoP', 'Apellido paterno', $a['apellidoP'] ?? '', ['maxlength' => 60], 'col-md-4') ?>
                        <?= campo('apellidoM', 'Apellido materno', $a['apellidoM'] ?? '', ['maxlength' => 60], 'col-md-4') ?>
                        <?= campo('telefono', 'Teléfono celular', $a['telefono'] ?? '', ['type' => 'tel', 'maxlength' => 10, 'inputmode' => 'numeric', 'pattern' => '\d{10}', 'placeholder' => '10 dígitos'], 'col-md-4') ?>
                        <?= campo_select('edad', 'Edad', $c['edades'], $a['edad'] ?? '', 'col-md-4') ?>
                        <?= campo_select('Sexo', 'Sexo', $c['sexos'], $a['Sexo'] ?? '', 'col-md-4') ?>
                    </div>

                    <div class="card-section-title"><i class="bi bi-geo-alt"></i>Domicilio</div>
                    <div class="row g-3">
                        <?= campo('domicilio', 'Calle y número', $a['domicilio'] ?? '', ['maxlength' => 150], 'col-md-8') ?>
                        <?= campo('cp', 'Código postal', $a['cp'] ?? '', ['maxlength' => 5, 'inputmode' => 'numeric', 'pattern' => '\d{5}'], 'col-md-4') ?>
                        <?= campo('colonia', 'Colonia', $a['colonia'] ?? '', ['maxlength' => 80], 'col-md-6') ?>
                        <?= campo('ciudad', 'Ciudad', $a['ciudad'] ?? '', ['maxlength' => 80], 'col-md-6') ?>
                    </div>

                    <div class="card-section-title"><i class="bi bi-mortarboard"></i>Datos escolares</div>
                    <div class="row g-3">
                        <?= campo_select('especialidad', 'Especialidad', $c['especialidades'], $a['especialidad'] ?? '', 'col-md-6') ?>
                        <?= campo_select('turno', 'Turno', $c['turnos'], $a['turno'] ?? '', 'col-md-6') ?>
                        <?= campo_select('semestre', 'Semestre', array_combine($c['semestres'], array_map(fn ($s) => "{$s}° semestre", $c['semestres'])), $a['semestre'] ?? '', 'col-md-6') ?>
                        <?= campo_select('grupo', 'Grupo', $c['grupos'], $a['grupo'] ?? '', 'col-md-6') ?>
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2 justify-content-end py-3">
                    <?php if ($modoAdmin): ?><a href="<?= url('alumnos') ?>" class="btn btn-light">Cancelar</a><?php endif ?>
                    <button class="btn btn-primary px-4" type="submit"><i class="bi bi-check2 me-1"></i>Guardar datos</button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <div class="stat-icon tone-accent"><i class="bi bi-info-circle"></i></div>
                        <div class="small">
                            <div class="fw-bold mb-1">¿Por qué es importante?</div>
                            Con estos datos se elaboran tu <strong>carta de presentación</strong> y tu <strong>carta de liberación</strong>
                            de Servicio Social y Prácticas Profesionales. Verifica que tu nombre esté escrito correctamente.
                        </div>
                    </div>
                    <?php if ($modoAdmin && !empty($a['correo'])): ?>
                        <hr>
                        <dl class="dl-grid small mb-0">
                            <dt>Correo</dt><dd><?= e($a['correo']) ?></dd>
                            <dt>Actualizado</dt><dd><?= fecha_es($a['updated_at'] ?? null) ?></dd>
                        </dl>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</form>
