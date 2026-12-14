<?php /** @var \App\Models\Programa $p */ $r = $registro; $maxMb = (int) config('app.max_upload_mb'); ?>
<div class="alert alert-light border d-flex gap-2 small">
    <i class="bi bi-info-circle text-brand mt-1"></i>
    <div>Sube cada informe en <strong>PDF</strong> (máximo <?= $maxMb ?> MB) a partir de su fecha de entrega. Después de subirlo quedará
        <strong>en revisión</strong>; si es marcado como <span class="text-danger fw-semibold">incorrecto</span>, elimínalo y sube la versión corregida.</div>
</div>

<div class="row g-3">
    <?php foreach ($p->rangoInformes() as $n):
        $archivo = $r["informe_{$n}"] ?? null;
        $estatus = $r["statusInforme{$n}"] ?? 'En Revision';
        $disponible = $p->informeDisponible($n, $fechas); ?>
        <div class="col-md-6 col-xxl-<?= $p->informes === 4 ? 3 : 4 ?>">
            <div class="informe-card <?= $disponible ? '' : 'locked' ?>">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="num <?= $archivo ? ($estatus === 'Correcto' ? 'tone-green' : ($estatus === 'Incorrecto' ? 'tone-brand' : 'tone-accent')) : 'tone-gray' ?>"><?= $n ?></div>
                    <div>
                        <div class="fw-bold"><?= e($p->nombreInforme($n)) ?></div>
                        <div class="small text-muted">Entrega: <?= fecha_es($fechas["fecha_informe_{$n}"]) ?></div>
                    </div>
                </div>

                <?php if ($archivo): ?>
                    <div class="mb-3"><?= badge_estatus($estatus) ?></div>
                    <div class="mt-auto d-flex gap-2">
                        <a href="<?= url("{$p->slug}/mis-informes/{$n}/ver") ?>" target="_blank" class="btn btn-light border btn-sm flex-fill"><i class="bi bi-eye me-1"></i>Ver</a>
                        <?php if ($estatus !== 'Correcto'): ?>
                            <form method="post" action="<?= url("{$p->slug}/mis-informes/{$n}/eliminar") ?>" class="flex-fill"
                                  data-confirm="¿Eliminar <?= e(mb_strtolower($p->nombreInforme($n))) ?>? Podrás subir una nueva versión." data-confirm-btn="Eliminar">
                                <?= csrf_field() ?>
                                <button class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-trash me-1"></i>Eliminar</button>
                            </form>
                        <?php endif ?>
                    </div>
                <?php elseif ($disponible): ?>
                    <form method="post" action="<?= url("{$p->slug}/mis-informes/{$n}") ?>" enctype="multipart/form-data" class="mt-auto">
                        <?= csrf_field() ?>
                        <input type="file" name="informe" accept="application/pdf" class="form-control form-control-sm mb-2" required
                               onchange="if(this.files[0] && this.files[0].size > <?= $maxMb ?>*1048576){ App.toast('El archivo pesa más de <?= $maxMb ?> MB.', 'danger'); this.value=''; }">
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-cloud-arrow-up me-1"></i>Entregar informe</button>
                    </form>
                <?php else: ?>
                    <div class="mt-auto small text-muted"><i class="bi bi-lock me-1"></i>Disponible a partir del <?= fecha_es($fechas["fecha_informe_{$n}"], 'larga') ?>.</div>
                <?php endif ?>
            </div>
        </div>
    <?php endforeach ?>
</div>
