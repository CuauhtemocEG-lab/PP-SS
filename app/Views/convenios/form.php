<?php migas(['Convenios' => 'convenios', $empresa['nombre_empresa'] => null]); $em = $empresa; ?>
<div class="row g-3">
    <div class="col-lg-5 order-lg-2">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <span>Datos de la empresa</span>
                <a href="<?= url("empresas/{$em['id_empresa']}/editar") ?>" class="btn btn-sm btn-light border ms-auto"><i class="bi bi-pencil me-1"></i>Editar</a>
            </div>
            <div class="card-body">
                <h6 class="fw-bold"><?= e($em['nombre_empresa']) ?></h6>
                <dl class="dl-grid small mb-0">
                    <dt>Titular</dt><dd><?= e(trim(($em['grado'] ?? '') . ' ' . ($em['nombre_encargado'] ?? ''))) ?: '—' ?></dd>
                    <dt>Cargo</dt><dd><?= e($em['cargo'] ?: '—') ?></dd>
                    <dt>Oficio</dt><dd><?= e($em['oficio'] ?: '—') ?> · <?= fecha_es($em['fecha']) ?></dd>
                    <dt>RFC</dt><dd><?= e($em['rfc'] ?: '—') ?></dd>
                    <dt>Giro</dt><dd><?= e($em['giro_org'] ?: '—') ?></dd>
                    <dt>Sector</dt><dd><?= e($em['sector'] ?: '—') ?></dd>
                    <dt>Contacto</dt><dd><?= e($em['correo'] ?: '—') ?><br><?= e($em['telefono'] ?: '') ?></dd>
                    <dt>Domicilio</dt><dd><?= e(implode(', ', array_filter([$em['domicilio'], $em['colonia'], $em['ciudad'], $em['cp']]))) ?: '—' ?></dd>
                </dl>
                <?php if ($faltantes): ?>
                    <div class="alert alert-warning small mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>Faltan datos que aparecen en el convenio. Complétalos en <a href="<?= url("empresas/{$em['id_empresa']}/editar") ?>">Editar empresa</a> antes de descargar el documento.
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <form class="card" method="post" action="<?= url("empresas/{$em['id_empresa']}/convenio") ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-header"><?= $em['id_convenio'] ? 'Editar convenio' : 'Nuevo convenio' ?></div>
            <div class="card-body">
                <div class="row g-3">
                    <?= campo('denominar', 'Denominación de la empresa en el convenio', $em['denominar'] ?? '', ['maxlength' => 200, 'placeholder' => 'Ej. "LA EMPRESA", "LA DEPENDENCIA"'], 'col-12', true,
                        'Cómo se nombrará a la empresa dentro del texto del convenio.') ?>
                    <?= campo('fecha_inicio', 'Inicio de vigencia', $em['fecha_inicio'] ?? date('Y-m-d'), ['type' => 'date'], 'col-md-6') ?>
                    <?= campo('fecha_termino', 'Fin de vigencia', $em['fecha_termino'] ?? '', ['type' => 'date'], 'col-md-6') ?>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex flex-wrap gap-2 py-3">
                <?php if ($em['id_convenio']): ?>
                    <a href="<?= url("convenios/{$em['id_empresa']}/documento") ?>" class="btn btn-outline-primary"><i class="bi bi-file-earmark-word me-1"></i>Descargar convenio</a>
                <?php endif ?>
                <a href="<?= url('convenios') ?>" class="btn btn-light ms-auto">Cancelar</a>
                <button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>Guardar convenio</button>
            </div>
        </form>
    </div>
</div>
