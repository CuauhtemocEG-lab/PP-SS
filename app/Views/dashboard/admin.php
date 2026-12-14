<?php
use App\Core\Auth;

$vin = Auth::is(Auth::ADMIN);
$tarjetas = [
    ['Alumnos registrados', $resumen['registrados'], 'bi-person-badge', 'tone-brand', 'usuarios'],
    ['Con datos completos', $resumen['con_datos'], 'bi-mortarboard', 'tone-blue', 'alumnos'],
    ['Encuestas contestadas', $resumen['encuestados'], 'bi-clipboard2-check', 'tone-green', null],
];
if ($vin) {
    $tarjetas[] = ['Empresas', $resumen['empresas'], 'bi-buildings', 'tone-accent', 'empresas'];
    $tarjetas[] = ['Convenios vigentes', $resumen['convenios'], 'bi-file-earmark-check', 'tone-gray', 'convenios'];
    $tarjetas[] = ['En prácticas profesionales', $resumen['practicas'], 'bi-briefcase', 'tone-blue', 'practicas/alumnos'];
}
$tarjetas[] = ['En servicio social', $resumen['servicio'], 'bi-people', 'tone-brand', 'servicio/alumnos'];
$pct = $resumen['registrados'] ? round($resumen['encuestados'] * 100 / $resumen['registrados']) : 0;
?>
<div class="row g-3 mb-4">
    <?php foreach ($tarjetas as [$label, $valor, $icono, $tono, $href]): ?>
        <div class="col-sm-6 col-xl-3">
            <<?= $href ? 'a href="' . e(url($href)) . '"' : 'div' ?> class="card stat-card text-decoration-none text-reset">
                <div class="stat-icon <?= $tono ?>"><i class="bi <?= $icono ?>"></i></div>
                <div>
                    <div class="stat-value"><?= number_format((int) $valor) ?></div>
                    <div class="stat-label"><?= e($label) ?></div>
                </div>
            </<?= $href ? 'a' : 'div' ?>>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Encuesta de egresados</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-1 small"><span><?= $resumen['encuestados'] ?> de <?= $resumen['registrados'] ?> alumnos</span><strong><?= $pct ?>%</strong></div>
                <div class="progress mb-4" style="height:10px"><div class="progress-bar bg-brand" style="width: <?= $pct ?>%"></div></div>
                <div class="d-grid gap-2">
                    <a href="<?= url('reportes/egresados.xlsx') ?>" class="btn btn-outline-primary"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Descargar directorio de egresados (Excel)</a>
                    <a href="<?= url('reportes/sin-encuesta') ?>" class="btn btn-light border"><i class="bi bi-file-earmark-pdf me-1"></i>Alumnos que no han contestado (PDF)</a>
                    <a href="<?= url('guia-encuesta') ?>" target="_blank" class="btn btn-light border"><i class="bi bi-book me-1"></i>Guía rápida de la encuesta</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Avance de informes <span class="subtitle">· entregados / aprobados</span></div>
            <div class="card-body">
                <?php foreach (array_filter(['pp' => $informesPP, 'ss' => $informesSS]) as $tipo => $informes):
                    $p = \App\Models\Programa::of($tipo);
                    $total = $tipo === 'pp' ? max(1, $resumen['practicas']) : max(1, $resumen['servicio']); ?>
                    <div class="card-section-title"><i class="bi <?= $p->icono ?>"></i><?= e($p->nombre) ?></div>
                    <?php foreach ($informes as $n => $i): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><?= e($p->nombreInforme($n)) ?></span>
                                <span class="text-muted"><?= $i['entregados'] ?> entregados · <strong class="text-success"><?= $i['correctos'] ?> aprobados</strong></span>
                            </div>
                            <div class="progress" style="height:8px">
                                <div class="progress-bar bg-success" style="width: <?= round($i['correctos'] * 100 / $total) ?>%"></div>
                                <div class="progress-bar" style="background: var(--accent); width: <?= round(($i['entregados'] - $i['correctos']) * 100 / $total) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach ?>
                    <div class="text-end mb-2"><a href="<?= url("{$p->slug}/revision") ?>" class="small fw-semibold">Revisar informes <i class="bi bi-arrow-right"></i></a></div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>
