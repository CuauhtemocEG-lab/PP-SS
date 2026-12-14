<?php $c = config('catalogos'); ?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span>Empresas registradas</span>
        <div class="ms-auto d-flex gap-2">
            <a href="<?= url('reportes/empresas') ?>" class="btn btn-light border btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>Reporte PDF</a>
            <button class="btn btn-light border btn-sm" data-bs-toggle="modal" data-bs-target="#modalEmpresa"><i class="bi bi-lightning me-1"></i>Alta rápida</button>
            <a href="<?= url('empresas/nueva') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nueva empresa</a>
        </div>
    </div>
    <div class="card-body">
        <table id="tablaEmpresas" class="table table-hover align-middle w-100">
            <thead><tr><th>Empresa</th><th>Sector</th><th>Correo</th><th>Teléfono</th><th>Convenio</th><th>SAT</th><th></th></tr></thead>
        </table>
    </div>
</div>

<div class="modal fade" id="modalEmpresa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('empresas/rapida') ?>" data-ajax data-reload="tablaEmpresas">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-lightning me-2 text-brand"></i>Alta rápida de empresa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nombre de la empresa</label>
                        <input type="text" name="nombre_empresa" class="form-control" maxlength="200" required data-check="empresa" data-check-target="#empresaEstado">
                        <div id="empresaEstado" class="mt-1"></div>
                    </div>
                    <?= campo_select('tipo_org', 'Tipo de organización', $c['tipos_org'], '', 'col-12') ?>
                    <?= campo_select('giro_org', 'Giro', $c['giros_org'], '', 'col-12') ?>
                    <?= campo_select('tamanio_org', 'Tamaño', $c['tamanios_org'], '', 'col-sm-6') ?>
                    <?= campo_select('sector', 'Sector', $c['sectores'], '', 'col-sm-6') ?>
                </div>
                <div class="ajax-result mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Registrar</button>
            </div>
        </form>
    </div>
</div>

<?php push('scripts') ?>
<script>
App.table('#tablaEmpresas', 'api/empresas', [
    { data: 'nombre_empresa', render: (v, t, r) => `<div class="fw-semibold">${App.e(v)}</div>` +
        (r.registrada_por ? `<div class="small text-muted"><i class="bi bi-person me-1"></i>Propuesta por alumno ${App.e(r.registrada_por)}</div>` : '') },
    { data: 'sector', render: (v) => v ? `<span class="badge ${v === 'Pública' ? 'text-bg-light border' : 'bg-brand-light text-brand'}">${App.e(v)}</span>` : '' },
    { data: 'correo', render: (v) => v ? `<a href="mailto:${App.e(v)}">${App.e(v)}</a>` : '<span class="text-muted">—</span>' },
    { data: 'telefono', render: (v) => App.e(v || '—') },
    { data: 'tiene_convenio', className: 'text-center', render: (v, t, r) => +v
        ? `<a href="${App.url('empresas/' + r.id_empresa + '/convenio')}" class="badge text-bg-success text-decoration-none">Vigente</a>`
        : `<a href="${App.url('empresas/' + r.id_empresa + '/convenio')}" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-plus me-1"></i>Crear</a>` },
    { data: 'archivo_sat', className: 'text-center', orderable: false, render: (v, t, r) => v
        ? App.btn(App.url(`empresas/${r.id_empresa}/sat`), 'bi-file-earmark-pdf', 'Constancia SAT', 'outline-secondary').replace('<a ', '<a target="_blank" ')
        : '<span class="text-muted">—</span>' },
    { data: null, orderable: false, searchable: false, className: 'table-actions', render: (r) =>
        App.btn(App.url(`empresas/${r.id_empresa}/editar`), 'bi-pencil', 'Editar') + ' ' +
        App.btnPost(App.url(`empresas/${r.id_empresa}/eliminar`), 'bi-trash', 'Eliminar',
            `¿Eliminar "${r.nombre_empresa}"? También se eliminará su convenio y los alumnos asignados quedarán sin empresa.`) },
]);
</script>
<?php endpush() ?>
