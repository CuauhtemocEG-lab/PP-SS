<?php migas(['Cuentas' => 'usuarios', 'Editar' => null]); $u = $cuenta; ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <form class="card" method="post" action="<?= url("usuarios/{$u['usuario']}/editar") ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-header d-flex align-items-center">
                <span>Cuenta <?= e($u['usuario']) ?></span>
                <span class="ms-auto small text-muted">Último acceso: <?= $u['last_session'] ? fecha_es($u['last_session']) . ' ' . date('H:i', strtotime($u['last_session'])) : 'nunca' ?></span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?= campo('usuario', 'Número de control', $u['usuario'], ['maxlength' => 14, 'inputmode' => 'numeric'], 'col-md-6') ?>
                    <?= campo('nombre', 'Nombre de usuario', $u['nombre'], ['maxlength' => 100], 'col-md-6') ?>
                    <?= campo('correo', 'Correo electrónico', $u['correo'], ['type' => 'email', 'maxlength' => 120], 'col-md-12') ?>
                    <?= campo('password', 'Nueva contraseña', '', ['type' => 'text', 'autocomplete' => 'off', 'placeholder' => 'Déjalo vacío para no cambiarla'], 'col-md-12', false) ?>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="activacion" name="activacion" value="1" <?= (int) $u['activacion'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="activacion">Cuenta activada (puede iniciar sesión)</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex gap-2 justify-content-end py-3">
                <a href="<?= url('usuarios') ?>" class="btn btn-light">Cancelar</a>
                <button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>Guardar cambios</button>
            </div>
        </form>
    </div>
</div>
