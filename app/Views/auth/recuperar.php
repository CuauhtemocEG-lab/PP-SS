<div class="stat-icon tone-brand mb-3"><i class="bi bi-envelope-paper"></i></div>
<h1 class="mb-1">¿Olvidaste tu contraseña?</h1>
<p class="text-muted mb-4">Escribe el correo con el que te registraste y te enviaremos un enlace para crear una nueva.</p>
<form method="post" action="<?= url('recuperar') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-4">
        <label class="form-label" for="correo">Correo electrónico</label>
        <input type="email" class="form-control" id="correo" name="correo" value="<?= e(old('correo')) ?>" required autofocus>
    </div>
    <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit"><i class="bi bi-send me-1"></i>Enviar enlace</button>
</form>
<div class="text-center mt-4 small"><a href="<?= url('login') ?>"><i class="bi bi-arrow-left me-1"></i>Volver a iniciar sesión</a></div>
