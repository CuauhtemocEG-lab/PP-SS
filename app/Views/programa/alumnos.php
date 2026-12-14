<?php /** @var \App\Models\Programa $p */ ?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span>Alumnos inscritos en <?= e($p->nombre) ?></span>
        <div class="ms-auto d-flex gap-2">
            <a href="<?= url('reportes/' . $p->slug) ?>" class="btn btn-light border btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>Reporte PDF</a>
            <a href="<?= url("{$p->slug}/revision") ?>" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Revisar informes</a>
        </div>
    </div>
    <div class="card-body">
        <table id="tablaPrograma" class="table table-hover align-middle w-100">
            <thead><tr><th>No. control</th><th>Alumno</th><th>Empresa</th><th>Responsable</th><th class="text-center">Carta</th><th></th></tr></thead>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCorreo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content" method="post" action="<?= url('correo') ?>" enctype="multipart/form-data" data-ajax>
            <?= csrf_field() ?>
            <input type="hidden" name="matricula">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-envelope me-2 text-brand"></i>Enviar correo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 small">Para: <strong class="dest-nombre"></strong> &lt;<span class="dest-correo"></span>&gt;</div>
                <div class="mb-3">
                    <label class="form-label">Asunto</label>
                    <input type="text" name="asunto" class="form-control" maxlength="150" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mensaje</label>
                    <textarea name="mensaje" class="form-control" rows="6" maxlength="5000" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Adjuntar archivo <span class="text-muted fw-normal">(opcional, p. ej. la carta de presentación firmada)</span></label>
                    <input type="file" name="documento" class="form-control">
                </div>
                <div class="ajax-result"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Enviar</button>
            </div>
        </form>
    </div>
</div>

<?php push('scripts') ?>
<script>
const slug = <?= json_encode($p->slug) ?>;
App.table('#tablaPrograma', 'api/' + slug, [
    { data: 'Matricula', render: (v) => `<span class="font-monospace">${App.e(v)}</span>` },
    { data: null, render: (r) => `<div class="fw-semibold">${App.e(App.nombre(r))}</div><div class="small text-muted">${App.e(r.especialidad || '')}</div>` },
    { data: 'nombre_empresa', render: App.e },
    { data: null, render: (r) => `${App.e(r.grado_tutor || '')} ${App.e(r.nombre_tutor || '')}<div class="small text-muted">${App.e(r.cargo_tutor || '')} · ${App.e(r.area || '')}</div>` },
    { data: null, orderable: false, searchable: false, className: 'text-center', render: (r) =>
        App.btn(App.url(`${slug}/alumnos/${r.Matricula}/carta`), 'bi-file-earmark-word', 'Carta de presentación (Word)', 'outline-primary') },
    { data: null, orderable: false, searchable: false, className: 'table-actions', render: (r) =>
        `<button type="button" class="btn btn-sm btn-outline-secondary" title="Enviar correo" data-correo='${App.e(JSON.stringify({ m: r.Matricula, n: App.nombre(r), c: r.correo }))}'><i class="bi bi-envelope"></i></button> ` +
        App.btn(App.url(`${slug}/alumnos/${r.Matricula}/editar`), 'bi-pencil', 'Editar registro') + ' ' +
        App.btnPost(App.url(`${slug}/alumnos/${r.Matricula}/baja`), 'bi-person-dash', 'Dar de baja',
            `¿Dar de baja a ${App.nombre(r)} de <?= e($p->nombre) ?>? Se borrará su registro y sus informes entregados.`, 'Dar de baja') },
]);

document.addEventListener('click', (ev) => {
    const b = ev.target.closest('[data-correo]');
    if (!b) return;
    const d = JSON.parse(b.dataset.correo);
    const m = document.getElementById('modalCorreo');
    m.querySelector('[name="matricula"]').value = d.m;
    m.querySelector('.dest-nombre').textContent = d.n;
    m.querySelector('.dest-correo').textContent = d.c;
    bootstrap.Modal.getOrCreateInstance(m).show();
});
</script>
<?php endpush() ?>
