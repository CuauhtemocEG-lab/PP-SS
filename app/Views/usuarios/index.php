<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span>Cuentas de alumnos <span class="subtitle">· activación, último acceso y encuesta</span></span>
        <div class="ms-auto d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-light border btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-file-earmark-pdf me-1"></i>Reportes</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= url('reportes/usuarios') ?>">Todas las cuentas</a></li>
                    <li><a class="dropdown-item" href="<?= url('reportes/sin-encuesta') ?>">Sin encuesta de egresados</a></li>
                </ul>
            </div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUsuario"><i class="bi bi-person-plus me-1"></i>Nueva cuenta</button>
        </div>
    </div>
    <div class="card-body">
        <table id="tablaUsuarios" class="table table-hover align-middle w-100">
            <thead><tr><th>No. control</th><th>Nombre</th><th>Correo</th><th>Último acceso</th><th>Estado</th><th>Encuesta</th><th></th></tr></thead>
        </table>
    </div>
</div>

<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('usuarios') ?>" data-ajax data-reload="tablaUsuarios">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2 text-brand"></i>Nueva cuenta de alumno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">La cuenta se crea <strong>activada</strong>; el alumno podrá entrar de inmediato.</p>
                <div class="mb-3">
                    <label class="form-label">Número de control</label>
                    <input type="text" name="usuario" class="form-control" maxlength="14" inputmode="numeric" required data-check="usuario" data-check-target="#nuevoUsuarioEstado">
                    <div id="nuevoUsuarioEstado" class="mt-1"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nombre de usuario</label>
                    <input type="text" name="nombre" class="form-control" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" class="form-control" maxlength="120" required data-check="correo" data-check-target="#nuevoCorreoEstado">
                    <div id="nuevoCorreoEstado" class="mt-1"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Contraseña inicial</label>
                    <input type="text" name="password" class="form-control" minlength="8" required autocomplete="off">
                    <div class="form-text">Mínimo 8 caracteres, con letras y números. Pide al alumno que la cambie al entrar.</div>
                </div>
                <div class="ajax-result"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Crear cuenta</button>
            </div>
        </form>
    </div>
</div>

<?php push('scripts') ?>
<script>
App.table('#tablaUsuarios', 'api/usuarios', [
    { data: 'usuario', render: (v) => `<span class="font-monospace">${App.e(v)}</span>` },
    { data: 'nombre', render: App.e },
    { data: 'correo', render: (v) => `<a href="mailto:${App.e(v)}">${App.e(v)}</a>` },
    { data: 'last_session', render: (v, t) => t === 'display' ? App.fecha(v) : (v || '') },
    { data: 'activacion', render: (v) => +v ? '<span class="badge text-bg-success">Activa</span>' : '<span class="badge text-bg-secondary">Sin activar</span>' },
    { data: 'encuesta', render: (v) => +v ? '<i class="bi bi-check-circle-fill text-success" title="Contestada"></i>' : '<i class="bi bi-dash-circle text-muted" title="Pendiente"></i>', className: 'text-center' },
    { data: null, orderable: false, searchable: false, className: 'table-actions', render: (r) =>
        App.btn(App.url(`usuarios/${r.usuario}/editar`), 'bi-pencil', 'Editar') + ' ' +
        App.btnPost(App.url(`usuarios/${r.usuario}/eliminar`), 'bi-trash', 'Eliminar',
            `¿Eliminar la cuenta ${r.usuario}? Se borrarán también sus datos, registros e informes.`) },
]);
</script>
<?php endpush() ?>
