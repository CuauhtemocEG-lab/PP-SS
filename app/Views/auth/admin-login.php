<span class="badge text-bg-light border mb-3"><i class="bi bi-shield-lock me-1"></i>Personal administrativo</span>
<h1 class="mb-1">Acceso administrativo</h1>
<p class="text-muted mb-4">Departamento de Vinculación y Servicio Social.</p>

<form method="post" action="<?= url('admin/login') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="correo">Correo electrónico</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="correo" name="correo" value="<?= e(old('correo')) ?>" autocomplete="username" required autofocus>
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
    <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit">Entrar al panel <i class="bi bi-arrow-right ms-1"></i></button>
</form>
<div class="text-center mt-4 small"><a href="<?= url('login') ?>"><i class="bi bi-arrow-left me-1"></i>Acceso de alumnos</a></div>
