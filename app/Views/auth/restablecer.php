<div class="stat-icon tone-brand mb-3"><i class="bi bi-shield-lock"></i></div>
<h1 class="mb-1">Crea una nueva contraseña</h1>
<p class="text-muted mb-4">Mínimo 8 caracteres, con letras y números.</p>
<form method="post" action="<?= url('restablecer') ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="user_id" value="<?= (int) $user_id ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="mb-3">
        <label class="form-label" for="password">Nueva contraseña</label>
        <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" required autofocus>
    </div>
    <div class="mb-4">
        <label class="form-label" for="con_password">Confirmar contraseña</label>
        <input type="password" class="form-control" id="con_password" name="con_password" minlength="8" autocomplete="new-password" required>
    </div>
    <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit"><i class="bi bi-check2 me-1"></i>Guardar contraseña</button>
</form>
