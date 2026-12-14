<div class="alert alert-light border small d-flex gap-2">
    <i class="bi bi-lightbulb text-accent mt-1"></i>
    <div>Las plantillas son documentos Word (.docx) con marcadores entre <code>${ }</code> que el sistema reemplaza automáticamente.
        Por ejemplo <code>${nombre}</code>, <code>${apellidop}</code>, <code>${especialidad}</code>, <code>${fecha}</code>.
        Descarga la plantilla actual para ver todos los marcadores disponibles antes de subir una nueva.</div>
</div>
<div class="row g-3">
    <?php foreach ($tipos as $campo => [$documento, $programa]): $archivo = $actuales[$campo] ?? null; ?>
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <div class="stat-icon tone-blue"><i class="bi bi-file-earmark-word"></i></div>
                        <div>
                            <div class="fw-bold"><?= e($documento) ?></div>
                            <div class="small text-muted"><?= e($programa) ?></div>
                        </div>
                    </div>
                    <div class="small mb-3">
                        <?php if ($archivo && is_file(storage_path('plantillas/' . $archivo))): ?>
                            <i class="bi bi-check-circle text-success me-1"></i><a href="<?= url("formatos/{$campo}/descargar") ?>"><?= e($archivo) ?></a>
                            <button type="button" class="btn btn-outline-secondary btn-sm w-100 mt-2" data-preview="<?= e(url("formatos/{$campo}/descargar")) ?>" data-titulo="<?= e("{$documento} · {$programa}") ?>">
                                <i class="bi bi-eye me-1"></i>Vista previa
                            </button>
                        <?php else: ?>
                            <i class="bi bi-exclamation-circle text-danger me-1"></i>No hay plantilla cargada
                        <?php endif ?>
                    </div>
                    <form method="post" action="<?= url("formatos/{$campo}") ?>" enctype="multipart/form-data" class="mt-auto">
                        <?= csrf_field() ?>
                        <input type="file" name="plantilla" class="form-control form-control-sm mb-2" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
                        <button class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-upload me-1"></i>Reemplazar plantilla</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-eye me-2"></i><span data-preview-titulo>Vista previa</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body bg-body-secondary p-0">
                <div class="small text-muted px-3 pt-2">Vista aproximada: el formato exacto puede variar ligeramente respecto a Word. Los marcadores <code>${ }</code> se muestran tal cual.</div>
                <div data-preview-body class="p-3"></div>
            </div>
        </div>
    </div>
</div>

<?php push('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/docx-preview@0.3.5/dist/docx-preview.min.js"></script>
<script>
(() => {
    const modalEl = document.getElementById('modalPreview');
    const modal = new bootstrap.Modal(modalEl);
    const body = modalEl.querySelector('[data-preview-body]');
    const titulo = modalEl.querySelector('[data-preview-titulo]');
    const cargando = '<div class="text-center text-muted py-5"><div class="spinner-border mb-2"></div><div>Cargando plantilla…</div></div>';

    async function mostrar(origen, nombre) {
        titulo.textContent = nombre;
        body.innerHTML = cargando;
        modal.show();
        try {
            const datos = typeof origen === 'string'
                ? await fetch(origen, { credentials: 'same-origin' }).then(r => { if (!r.ok) throw new Error(r.status); return r.blob(); })
                : origen;
            body.innerHTML = '';
            await docx.renderAsync(datos, body, null, { inWrapper: true, ignoreLastRenderedPageBreak: true });
        } catch (e) {
            body.innerHTML = '<div class="alert alert-danger m-3"><i class="bi bi-exclamation-triangle me-1"></i>No se pudo mostrar la vista previa. Descarga el archivo para revisarlo.</div>';
        }
    }

    document.querySelectorAll('[data-preview]').forEach(btn =>
        btn.addEventListener('click', () => mostrar(btn.dataset.preview, btn.dataset.titulo)));

    // Vista previa del archivo seleccionado antes de subirlo.
    document.querySelectorAll('input[name="plantilla"]').forEach(input => {
        const link = document.createElement('button');
        link.type = 'button';
        link.className = 'btn btn-link btn-sm p-0 mb-2 d-none';
        link.innerHTML = '<i class="bi bi-eye me-1"></i>Previsualizar archivo seleccionado';
        input.after(link);
        input.addEventListener('change', () => link.classList.toggle('d-none', !input.files.length));
        link.addEventListener('click', () => input.files[0] && mostrar(input.files[0], input.files[0].name + ' (sin subir)'));
    });
})();
</script>
<?php endpush() ?>
