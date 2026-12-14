<div class="<?= \App\Core\Auth::check() ? 'card' : '' ?>">
    <div class="empty-state">
        <i class="bi <?= $code === 404 ? 'bi-signpost-split' : ($code === 403 ? 'bi-shield-lock' : 'bi-exclamation-octagon') ?>"></i>
        <div class="display-6 fw-bold text-brand"><?= (int) $code ?></div>
        <p class="lead mt-2"><?= e($message) ?></p>
        <a href="<?= url('/') ?>" class="btn btn-primary mt-2"><i class="bi bi-house-door me-1"></i>Ir al inicio</a>
    </div>
</div>
