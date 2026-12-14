<?php
use App\Core\Auth;

$user = Auth::user();
$migas = $migas ?? \App\Core\View::shared('migas', []);
$iniciales = mb_strtoupper(mb_substr(preg_replace('/[^\p{L} ]/u', '', $user['nombre'] ?? 'U'), 0, 1) . mb_substr(strstr(($user['nombre'] ?? '') . ' ', ' ') ?: '', 1, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require base_path('app/Views/partials/head.php') ?>
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app">
    <?php require base_path('app/Views/partials/sidebar.php') ?>
    <div class="sidebar-backdrop"></div>

    <div class="main">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" data-sidebar-toggle aria-label="Menú"><i class="bi bi-list fs-5"></i></button>
            <div class="me-auto">
                <h1><?= e($titulo ?? '') ?></h1>
                <?php if (!empty($migas)): ?>
                    <nav aria-label="breadcrumb"><ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= url('/') ?>">Inicio</a></li>
                        <?php foreach ($migas as $texto => $href): ?>
                            <li class="breadcrumb-item <?= $href ? '' : 'active' ?>"><?= $href ? '<a href="' . e(url($href)) . '">' . e($texto) . '</a>' : e($texto) ?></li>
                        <?php endforeach ?>
                    </ol></nav>
                <?php endif ?>
            </div>
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2 border-0" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar"><?= e($iniciales ?: 'U') ?></span>
                    <span class="text-start d-none d-sm-block lh-sm">
                        <span class="d-block fw-semibold small"><?= e($user['nombre']) ?></span>
                        <span class="d-block text-muted" style="font-size:.72rem"><?= e(Auth::nombreRol()) ?><?= Auth::isAlumno() ? ' · ' . e($user['usuario']) : '' ?></span>
                    </span>
                    <i class="bi bi-chevron-down small text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">Mi cuenta</h6></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalPassword"><i class="bi bi-key me-2"></i>Cambiar contraseña</a></li>
                    <?php if (Auth::isAdmin()): ?>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalAdmin"><i class="bi bi-person-plus me-2"></i>Agregar administrador</a></li>
                        <li><a class="dropdown-item" href="<?= url('formatos') ?>"><i class="bi bi-file-earmark-word me-2"></i>Formatos de documentos</a></li>
                    <?php endif ?>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?>
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content">
            <?php require base_path('app/Views/partials/alerts.php') ?>
            <?= $content ?>
        </main>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
            <span><?= e(config('app.plantel.nombre')) ?></span>
            <span><?= e(config('app.plantel.telefonos')) ?> · <?= e(config('app.plantel.correo')) ?></span>
        </footer>
    </div>
</div>

<?php require base_path('app/Views/partials/modales.php') ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toasts"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/tablas.js') ?>"></script>
<?= \App\Core\View::section('scripts') ?>
</body>
</html>
