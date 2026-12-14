<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span>Empresas con convenio</span>
        <div class="dropdown ms-auto">
            <button class="btn btn-light border btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-file-earmark-pdf me-1"></i>Reportes</button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= url('reportes/convenios') ?>">Todos los convenios</a></li>
                <li><a class="dropdown-item" href="<?= url('reportes/convenios-publicos') ?>">Sector público</a></li>
                <li><a class="dropdown-item" href="<?= url('reportes/convenios-privados') ?>">Sector privado</a></li>
            </ul>
        </div>
    </div>
    <div class="card-body">
        <table id="tablaConvenios" class="table table-hover align-middle w-100">
            <thead><tr><th>Empresa</th><th>Sector</th><th>Denominación</th><th>Vigencia</th><th>Estado</th><th></th></tr></thead>
        </table>
    </div>
</div>
<?php push('scripts') ?>
<script>
const hoy = new Date().toISOString().slice(0, 10);
App.table('#tablaConvenios', 'api/convenios', [
    { data: 'nombre_empresa', render: (v) => `<span class="fw-semibold">${App.e(v)}</span>` },
    { data: 'sector', render: App.e },
    { data: 'denominar', render: App.e },
    { data: 'fecha_inicio', render: (v, t, r) => t === 'display' ? `${App.fecha(r.fecha_inicio)} – ${App.fecha(r.fecha_termino)}` : v },
    { data: 'fecha_termino', render: (v) => v >= hoy ? '<span class="badge text-bg-success">Vigente</span>' : '<span class="badge text-bg-secondary">Vencido</span>' },
    { data: null, orderable: false, searchable: false, className: 'table-actions', render: (r) =>
        App.btn(App.url(`convenios/${r.id_empresa}/documento`), 'bi-file-earmark-word', 'Descargar convenio (Word)', 'outline-primary') + ' ' +
        App.btn(App.url(`empresas/${r.id_empresa}/convenio`), 'bi-pencil', 'Editar') + ' ' +
        App.btnPost(App.url(`convenios/${r.id_empresa}/eliminar`), 'bi-trash', 'Eliminar convenio',
            `¿Eliminar el convenio con "${r.nombre_empresa}"? La empresa seguirá registrada.`) },
]);
</script>
<?php endpush() ?>
