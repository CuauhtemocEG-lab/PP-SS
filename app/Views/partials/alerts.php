<?php
/** Mensajes flash (éxito, error, aviso). Los errores de validación llegan como lista. */
$iconos = ['success' => 'bi-check-circle-fill', 'danger' => 'bi-exclamation-triangle-fill', 'warning' => 'bi-exclamation-circle-fill', 'info' => 'bi-info-circle-fill'];
foreach (\App\Core\Session::messages() as $tipo => $mensaje): ?>
    <div class="alert alert-<?= $tipo ?> alert-dismissible fade show d-flex gap-2" role="alert">
        <i class="bi <?= $iconos[$tipo] ?> flex-shrink-0 mt-1"></i>
        <div>
            <?php if (is_array($mensaje) && count($mensaje) > 1): ?>
                <strong>Revisa lo siguiente:</strong>
                <ul class="mb-0 mt-1 ps-3"><?php foreach ($mensaje as $m): ?><li><?= e($m) ?></li><?php endforeach ?></ul>
            <?php else: ?>
                <?= e(is_array($mensaje) ? reset($mensaje) : $mensaje) ?>
            <?php endif ?>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endforeach ?>
