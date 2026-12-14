<?php use App\Core\Auth; ?>
<!-- Cambiar contraseña -->
<div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('cuenta/password') ?>" data-ajax>
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-key me-2 text-brand"></i>Cambiar contraseña</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Contraseña actual</label>
                    <input type="password" name="actual" class="form-control" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                    <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Confirmar nueva contraseña</label>
                    <input type="password" name="con_password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <div class="ajax-result"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php if (Auth::isAdmin()): ?>
<!-- Agregar administrador -->
<div class="modal fade" id="modalAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= url('cuenta/administradores') ?>" data-ajax>
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2 text-brand"></i>Agregar administrador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?php if (Auth::is(Auth::ADMIN)): ?>
                    <div class="mb-3">
                        <label class="form-label">Tipo de administrador</label>
                        <select name="tipo" class="form-select">
                            <option value="<?= Auth::ADMIN ?>">Vinculación (acceso total)</option>
                            <option value="<?= Auth::ADMIN_SS ?>">Servicio Social</option>
                        </select>
                    </div>
                <?php endif ?>
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico (con él inicia sesión)</label>
                    <input type="email" name="correo" class="form-control" required maxlength="120" data-check="correo" data-check-target="#adminCorreoEstado">
                    <div id="adminCorreoEstado" class="mt-1"></div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Confirmar</label>
                        <input type="password" name="con_password" class="form-control" required minlength="8" autocomplete="new-password">
                    </div>
                </div>
                <div class="ajax-result mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-person-check me-1"></i>Crear administrador</button>
            </div>
        </form>
    </div>
</div>
<?php endif ?>

<!-- Confirmación genérica -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="stat-icon tone-brand mx-auto mb-3"><i class="bi bi-exclamation-triangle"></i></div>
                <p class="confirm-message mb-0"></p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger confirm-ok">Sí, continuar</button>
            </div>
        </div>
    </div>
</div>
