<?php /** @var \App\Models\Programa $p */
migas([$p->nombre => "{$p->slug}/revision", 'Informe ' . $n => null]);
$estatus = $r["statusInforme{$n}"] ?? 'En Revision'; ?>
<div class="row g-3">
    <div class="col-xl-9">
        <iframe class="pdf-frame" src="<?= url("{$p->slug}/informes/{$r['Matricula']}/{$n}/archivo") ?>" title="Informe en PDF"></iframe>
    </div>
    <div class="col-xl-3">
        <div class="card mb-3">
            <div class="card-header">Estatus del informe</div>
            <div class="card-body">
                <div class="mb-3">Actual: <?= badge_estatus($estatus) ?></div>
                <form method="post" action="<?= url("{$p->slug}/informes/{$r['Matricula']}/{$n}") ?>">
                    <?= csrf_field() ?>
                    <div class="d-grid gap-2 mb-3">
                        <?php foreach (['Correcto' => ['success', 'bi-check-circle', 'Correcto'], 'En Revision' => ['warning', 'bi-hourglass-split', 'En revisión'], 'Incorrecto' => ['danger', 'bi-x-circle', 'Incorrecto']] as $valor => [$color, $icono, $texto]): ?>
                            <input type="radio" class="btn-check" name="estatus" id="est<?= md5($valor) ?>" value="<?= e($valor) ?>" <?= checked($estatus, $valor) ?>>
                            <label class="btn btn-outline-<?= $color ?> text-start" for="est<?= md5($valor) ?>"><i class="bi <?= $icono ?> me-2"></i><?= $texto ?></label>
                        <?php endforeach ?>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-check2 me-1"></i>Guardar estatus</button>
                </form>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-header">Alumno</div>
            <div class="card-body small">
                <div class="fw-semibold"><?= e(nombre_completo($r)) ?></div>
                <div class="text-muted mb-2"><?= e($r['Matricula']) ?> · <?= e($r['especialidad']) ?></div>
                <dl class="dl-grid mb-0">
                    <dt>Empresa</dt><dd><?= e($r['nombre_empresa'] ?? '—') ?></dd>
                    <dt>Responsable</dt><dd><?= e(trim(($r['grado_tutor'] ?? '') . ' ' . ($r['nombre_tutor'] ?? ''))) ?></dd>
                </dl>
            </div>
        </div>
        <div class="list-group">
            <?php foreach ($p->rangoInformes() as $i): ?>
                <?php if (!empty($r["informe_{$i}"])): ?>
                    <a href="<?= url("{$p->slug}/informes/{$r['Matricula']}/{$i}") ?>" class="list-group-item list-group-item-action d-flex align-items-center small <?= $i === $n ? 'active' : '' ?>" <?= $i === $n ? 'style="background:var(--brand);border-color:var(--brand)"' : '' ?>>
                        <?= e($p->nombreInforme($i)) ?><span class="ms-auto"><?= badge_estatus($r["statusInforme{$i}"] ?? null) ?></span>
                    </a>
                <?php else: ?>
                    <div class="list-group-item small text-muted d-flex"><?= e($p->nombreInforme($i)) ?><span class="ms-auto">No entregado</span></div>
                <?php endif ?>
            <?php endforeach ?>
        </div>
        <a href="<?= url("{$p->slug}/informes/{$r['Matricula']}/{$n}/archivo") ?>" target="_blank" class="btn btn-light border w-100 mt-3"><i class="bi bi-box-arrow-up-right me-1"></i>Abrir en otra pestaña</a>
    </div>
</div>
