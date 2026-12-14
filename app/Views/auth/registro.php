<h1 class="mb-1">Crea tu cuenta</h1>
<p class="text-muted mb-4">Te enviaremos un enlace a tu correo para activarla.</p>

<form method="post" action="<?= url('registro') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="nombre">Nombre de usuario <span class="req">*</span></label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= e(old('nombre')) ?>" maxlength="100" placeholder="Ej. Juan Pérez" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="usuario">Número de control <span class="req">*</span></label>
        <input type="text" class="form-control" id="usuario" name="usuario" value="<?= e(old('usuario')) ?>" inputmode="numeric"
               maxlength="14" pattern="\d{14}" placeholder="14 dígitos" required data-check="usuario" data-check-target="#usuarioEstado">
        <div id="usuarioEstado" class="mt-1"></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="correo_usuario">Correo electrónico <span class="req">*</span></label>
        <div class="input-group">
            <input type="text" class="form-control" id="correo_usuario" name="correo_usuario" value="<?= e(old('correo_usuario')) ?>"
                   placeholder="usuario" required data-check="correo" data-check-target="#correoEstado" data-check-suffix="#dominio">
            <select class="form-select" name="dominio" id="dominio" style="max-width: 46%">
                <?php foreach (config('catalogos.dominios_correo') as $d): ?>
                    <option <?= selected(old('dominio', '@gmail.com'), $d) ?>><?= e($d) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="form-text">Si tu correo es de otro dominio, escríbelo completo (con @).</div>
        <div id="correoEstado" class="mt-1"></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <label class="form-label" for="password">Contraseña <span class="req">*</span></label>
            <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="con_password">Confirmar <span class="req">*</span></label>
            <input type="password" class="form-control" id="con_password" name="con_password" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="col-12 form-text mt-1">Mínimo 8 caracteres, con letras y números.</div>
    </div>
    <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit"><i class="bi bi-person-plus me-1"></i>Registrarme</button>
</form>
<div class="text-center mt-4 small">¿Ya tienes cuenta? <a href="<?= url('login') ?>" class="fw-semibold">Inicia sesión</a></div>
