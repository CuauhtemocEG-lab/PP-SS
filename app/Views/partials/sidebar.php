<?php
use App\Core\Auth;

$ruta = (new \App\Core\Request())->path();
/** Marca como activo el enlace si la ruta actual coincide o empieza con él. */
$activo = fn (string $href, bool $exacto = false) => ($exacto ? $ruta === $href : ($ruta === $href || str_starts_with($ruta, rtrim($href, '/') . '/'))) ? 'active' : '';
$link = fn (string $href, string $icono, string $texto, bool $exacto = false) =>
    '<a class="nav-link ' . $activo($href, $exacto) . '" href="' . e(url($href)) . '"><i class="bi ' . $icono . '"></i><span>' . e($texto) . '</span></a>';
?>
<aside class="sidebar">
    <a class="sidebar-brand" href="<?= url('/') ?>">
        <div class="brand-mark">134</div>
        <div class="lh-sm">
            <div class="fw-bold">CBTis 134</div>
            <small>Vinculación</small>
        </div>
    </a>
    <nav class="sidebar-nav">
        <?= $link('/', 'bi-house-door', 'Inicio', true) ?>

        <?php if (Auth::isAlumno()): ?>
            <div class="nav-section">Mi información</div>
            <?= $link('/mis-datos', 'bi-person-vcard', 'Mis datos') ?>
            <?= $link('/mi-empresa', 'bi-building-add', 'Registrar empresa') ?>

            <div class="nav-section">Prácticas Profesionales</div>
            <?= $link('/practicas/registro', 'bi-briefcase', 'Mi registro') ?>
            <?= $link('/practicas/informes', 'bi-file-earmark-arrow-up', 'Mis informes') ?>

            <div class="nav-section">Servicio Social</div>
            <?= $link('/servicio/registro', 'bi-people', 'Mi registro') ?>
            <?= $link('/servicio/informes', 'bi-file-earmark-arrow-up', 'Mis informes') ?>

            <div class="nav-section">Egresados</div>
            <?= $link('/encuesta', 'bi-clipboard2-check', 'Encuesta de egresados') ?>
        <?php endif ?>

        <?php if (Auth::isAdmin()): ?>
            <div class="nav-section">Alumnos</div>
            <?= $link('/usuarios', 'bi-person-badge', 'Cuentas') ?>
            <?= $link('/alumnos', 'bi-mortarboard', 'Datos de alumnos') ?>

            <?php if (Auth::is(Auth::ADMIN)): ?>
                <div class="nav-section">Empresas</div>
                <?= $link('/empresas', 'bi-buildings', 'Empresas') ?>
                <?= $link('/convenios', 'bi-file-earmark-check', 'Convenios') ?>

                <div class="nav-section">Prácticas Profesionales</div>
                <?= $link('/practicas/fechas', 'bi-calendar-event', 'Periodo y fechas') ?>
                <?= $link('/practicas/alumnos', 'bi-briefcase', 'Alumnos inscritos') ?>
                <?= $link('/practicas/revision', 'bi-file-earmark-text', 'Revisión de informes') ?>
            <?php endif ?>

            <div class="nav-section">Servicio Social</div>
            <?= $link('/servicio/fechas', 'bi-calendar-event', 'Periodo y fechas') ?>
            <?= $link('/servicio/alumnos', 'bi-people', 'Alumnos inscritos') ?>
            <?= $link('/servicio/revision', 'bi-file-earmark-text', 'Revisión de informes') ?>

            <div class="nav-section">Reportes</div>
            <?= $link('/estadisticas', 'bi-bar-chart-line', 'Estadísticas') ?>
            <a class="nav-link" href="<?= url('reportes/egresados.xlsx') ?>"><i class="bi bi-file-earmark-spreadsheet"></i><span>Directorio de egresados</span></a>
            <?= $link('/formatos', 'bi-file-earmark-word', 'Formatos') ?>
        <?php endif ?>
    </nav>
    <div class="sidebar-footer">
        <?= e(config('app.plantel.corto')) ?> · Chilpancingo, Gro.<br>
        Ciclo <?= date('n') >= 8 ? date('Y') . '–' . (date('Y') + 1) : (date('Y') - 1) . '–' . date('Y') ?>
    </div>
</aside>
