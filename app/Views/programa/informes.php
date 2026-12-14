<?php /** @var \App\Models\Programa $p */ ?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span>Informes de <?= e($p->nombre) ?> <span class="subtitle">· haz clic en un informe para revisarlo y asignar su estatus</span></span>
        <a href="<?= url('reportes/informes-' . $p->tipo) ?>" class="btn btn-light border btn-sm ms-auto"><i class="bi bi-file-earmark-pdf me-1"></i>Reporte PDF</a>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
            <span><?= badge_estatus('Correcto') ?> aprobado</span>
            <span><?= badge_estatus('En Revision') ?> por revisar</span>
            <span><?= badge_estatus('Incorrecto') ?> requiere corrección</span>
            <span><span class="badge rounded-pill text-bg-light border">—</span> no entregado</span>
        </div>
        <table id="tablaInformes" class="table table-hover align-middle w-100">
            <thead><tr>
                <th>No. control</th><th>Alumno</th>
                <?php foreach ($p->rangoInformes() as $n): ?><th class="text-center"><?= $n === $p->informes ? 'Final' : "Informe {$n}" ?></th><?php endforeach ?>
                <th class="text-center">Liberación</th>
            </tr></thead>
        </table>
    </div>
</div>
<?php push('scripts') ?>
<script>
const slug = <?= json_encode($p->slug) ?>;
const cols = [
    { data: 'Matricula', render: (v) => `<span class="font-monospace">${App.e(v)}</span>` },
    { data: 'nombre', render: App.e },
];
for (let i = 0; i < <?= $p->informes ?>; i++) {
    cols.push({ data: null, className: 'text-center', orderable: false, render: (r) => {
        const inf = r.informes[i];
        if (!inf.entregado) return '<span class="badge rounded-pill text-bg-light border">—</span>';
        return `<a href="${App.url(`${slug}/informes/${r.Matricula}/${i + 1}`)}" class="text-decoration-none">${App.badgeEstatus(inf.estatus)}</a>`;
    }});
}
cols.push({ data: null, className: 'text-center', orderable: false, render: (r) => {
    const completo = r.informes.every((x) => x.entregado && x.estatus === 'Correcto');
    return App.btn(App.url(`${slug}/alumnos/${r.Matricula}/liberacion`), 'bi-award', completo ? 'Carta de liberación (Word)' : 'Carta de liberación (aún hay informes sin aprobar)', completo ? 'success' : 'outline-secondary');
}});
App.table('#tablaInformes', `api/${slug}/informes`, cols);
</script>
<?php endpush() ?>
