<?php /** @var \App\Models\Programa $p */ $f = $fechas; ?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <form class="card" method="post" action="<?= url("{$p->slug}/fechas") ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-header"><i class="bi <?= $p->icono ?> me-2 text-brand"></i>Periodo de <?= e($p->nombre) ?></div>
            <div class="card-body">
                <p class="small text-muted">Estas fechas aparecen en las cartas de liberación y determinan a partir de cuándo los alumnos pueden subir cada informe.</p>
                <div class="card-section-title"><i class="bi bi-calendar-range"></i>Periodo</div>
                <div class="row g-3">
                    <?= campo('fecha_inicio', 'Fecha de inicio', $f['fecha_inicio'], ['type' => 'date'], 'col-md-6') ?>
                    <?= campo('fecha_termino', 'Fecha de término', $f['fecha_termino'], ['type' => 'date'], 'col-md-6') ?>
                </div>
                <div class="card-section-title"><i class="bi bi-file-earmark-arrow-up"></i>Entrega de informes</div>
                <div class="row g-3">
                    <?php foreach ($p->rangoInformes() as $n): ?>
                        <?= campo("fecha_informe_{$n}", $p->nombreInforme($n), $f["fecha_informe_{$n}"], ['type' => 'date'], 'col-md-6') ?>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="card-footer bg-transparent text-end py-3">
                <button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>Guardar fechas</button>
            </div>
        </form>
    </div>
</div>
