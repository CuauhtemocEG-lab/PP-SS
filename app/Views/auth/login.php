<h1 class="mb-1">Bienvenido</h1>
<p class="text-muted mb-4">Ingresa con tu número de control para continuar.</p>

<form method="post" action="<?= url('login') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="usuario">Número de control</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control" id="usuario" name="usuario" value="<?= e(old('usuario')) ?>"
                   inputmode="numeric" maxlength="14" placeholder="14 dígitos" autocomplete="username" required autofocus>
        </div>
    </div>
    <div class="mb-2">
        <label class="form-label" for="password">Contraseña</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
            <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Mostrar contraseña"><i class="bi bi-eye"></i></button>
        </div>
    </div>
    <div class="text-end mb-4"><a href="<?= url('recuperar') ?>" class="small fw-semibold">¿Olvidaste tu contraseña?</a></div>
    <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit">Iniciar sesión <i class="bi bi-arrow-right ms-1"></i></button>
</form>

<div class="text-center mt-4 small">
    ¿No tienes cuenta? <a href="<?= url('registro') ?>" class="fw-semibold">Regístrate aquí</a>
</div>
<hr class="my-4">
<div class="text-center small text-muted">
    ¿Eres personal del plantel? <a href="<?= url('admin/login') ?>" class="fw-semibold">Acceso administrativo</a>
</div>
