<div class="card">
    <div class="card-header d-flex align-items-center">
        <span>Alumnos con datos capturados</span>
        <a href="<?= url('reportes/alumnos') ?>" class="btn btn-light border btn-sm ms-auto"><i class="bi bi-file-earmark-pdf me-1"></i>Reporte PDF</a>
    </div>
    <div class="card-body">
        <table id="tablaAlumnos" class="table table-hover align-middle w-100">
            <thead><tr><th>No. control</th><th>Nombre</th><th>Especialidad</th><th>Grupo</th><th>Turno</th><th>Teléfono</th><th></th></tr></thead>
        </table>
    </div>
</div>
<?php push('scripts') ?>
<script>
App.table('#tablaAlumnos', 'api/alumnos', [
    { data: 'Matricula', render: (v) => `<span class="font-monospace">${App.e(v)}</span>` },
    { data: null, render: (r) => App.e(App.nombre(r)) },
    { data: 'especialidad', render: App.e },
    { data: null, render: (r) => r.semestre ? `${App.e(r.semestre)}° "${App.e(r.grupo)}"` : '' },
    { data: 'turno', render: App.e },
    { data: 'telefono', render: (v) => v ? `<a href="tel:${App.e(v)}">${App.e(v)}</a>` : '' },
    { data: null, orderable: false, searchable: false, className: 'table-actions', render: (r) =>
        App.btn(App.url(`alumnos/${r.Matricula}/editar`), 'bi-pencil', 'Editar datos') + ' ' +
        App.btnPost(App.url(`usuarios/${r.Matricula}/eliminar?volver=alumnos`), 'bi-trash', 'Eliminar alumno',
            `¿Eliminar al alumno ${r.Matricula}? Se borrará su cuenta con todos sus registros.`) },
]);
</script>
<?php endpush() ?>
