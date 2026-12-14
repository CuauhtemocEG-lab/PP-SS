<?php
use App\Models\Encuesta;

$colores = ['#8a2142', '#bc955c', '#2c5aa0', '#1f7a4a', '#6b5b95', '#d9822b', '#5a6b7b', '#c0392b'];
?>
<div class="row g-3 mb-3">
    <?php foreach ([['Alumnos registrados', $resumen['registrados'], 'bi-person-badge', 'tone-brand'], ['Encuestas', $resumen['encuestados'], 'bi-clipboard2-check', 'tone-green'],
                    ['En prácticas', $resumen['practicas'], 'bi-briefcase', 'tone-blue'], ['En servicio social', $resumen['servicio'], 'bi-people', 'tone-accent']] as [$l, $v, $i, $t]): ?>
        <div class="col-6 col-xl-3"><div class="card stat-card"><div class="stat-icon <?= $t ?>"><i class="bi <?= $i ?>"></i></div>
            <div><div class="stat-value"><?= number_format($v) ?></div><div class="stat-label"><?= e($l) ?></div></div></div></div>
    <?php endforeach ?>
</div>

<div class="row g-3">
    <?php foreach ($graficas as $id => [$titulo, $datos, $tipo]): ?>
        <div class="<?= $tipo === 'bar' ? 'col-xl-6' : 'col-md-6 col-xl-4' ?>">
            <div class="card h-100">
                <div class="card-header"><?= e($titulo) ?></div>
                <div class="card-body">
                    <?php if (!$datos): ?>
                        <div class="empty-state py-4"><i class="bi bi-bar-chart"></i>Sin datos todavía</div>
                    <?php else: ?>
                        <div style="position:relative;height:<?= $tipo === 'bar' ? 280 : 240 ?>px"><canvas id="g_<?= e($id) ?>"></canvas></div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    <?php endforeach ?>

    <div class="col-12">
        <div class="card">
            <div class="card-header">Encuesta de egresados · satisfacción promedio <span class="subtitle">(1 = Nada … 4 = Mucho)</span></div>
            <div class="card-body">
                <?php if (!array_filter($promedios)): ?>
                    <div class="empty-state py-4"><i class="bi bi-clipboard2"></i>Aún no hay encuestas contestadas</div>
                <?php else: foreach (Encuesta::SATISFACCION as $n => $texto): $v = (float) ($promedios["p{$n}"] ?? 0); ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1"><span><?= e(ucfirst($texto)) ?></span><strong><?= number_format($v, 2) ?></strong></div>
                        <div class="progress" style="height:8px"><div class="progress-bar" style="width: <?= $v * 25 ?>%; background: <?= $v >= 3 ? '#1f7a4a' : ($v >= 2 ? 'var(--accent)' : 'var(--brand)') ?>"></div></div>
                    </div>
                <?php endforeach; endif ?>
            </div>
        </div>
    </div>
</div>

<?php push('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = 'Montserrat, system-ui, sans-serif';
Chart.defaults.color = '#666';
const colores = <?= json_encode($colores) ?>;
const graficas = <?= json_encode(array_map(fn ($g) => ['tipo' => $g[2], 'labels' => array_column($g[1], 'etiqueta'), 'data' => array_map('intval', array_column($g[1], 'total'))], $graficas), JSON_UNESCAPED_UNICODE) ?>;
Object.entries(graficas).forEach(([id, g]) => {
    const canvas = document.getElementById('g_' + id);
    if (!canvas) return;
    const bar = g.tipo === 'bar';
    new Chart(canvas, {
        type: g.tipo,
        data: { labels: g.labels, datasets: [{ data: g.data, backgroundColor: bar ? colores[0] : colores, borderRadius: bar ? 6 : 0, borderWidth: bar ? 0 : 2, borderColor: '#fff' }] },
        options: {
            maintainAspectRatio: false,
            indexAxis: bar ? 'y' : 'x',
            plugins: { legend: { display: !bar, position: 'bottom', labels: { boxWidth: 12 } } },
            scales: bar ? { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f0ecea' } }, y: { grid: { display: false } } } : {},
            cutout: g.tipo === 'doughnut' ? '62%' : undefined,
        },
    });
});
</script>
<?php endpush() ?>
