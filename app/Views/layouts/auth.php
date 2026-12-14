<!DOCTYPE html>
<html lang="es">
<head>
    <?php require base_path('app/Views/partials/head.php') ?>
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
    <aside class="auth-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1">
            <div class="brand-mark">134</div>
            <div>
                <div class="fw-bold">CBTis 134</div>
                <div class="small opacity-75">Departamento de Vinculación</div>
            </div>
        </div>
        <div class="position-relative" style="z-index:1">
            <h2 class="mb-4">Residencia Profesional: Servicio Social, Prácticas Profesionales y Convenios.</h2>
            <div class="feature"><i class="bi bi-building-check"></i><div>Agiliza la gestión de tus convenios, servicio social y prácticas profesionales.</div></div>
            <div class="feature"><i class="bi bi-file-earmark-arrow-up"></i><div>Entrega tus informes mensuales en PDF y consulta su estatus de revisión.</div></div>
            <div class="feature"><i class="bi bi-clipboard2-check"></i><div>Contesta la encuesta de egresados desde cualquier dispositivo.</div></div>
        </div>
        <div class="small opacity-75 position-relative" style="z-index:1">
            <?= e(config('app.plantel.lema')) ?><br>
            Chilpancingo, Guerrero
        </div>
    </aside>
    <main class="auth-panel">
        <div class="auth-card">
            <div class="d-lg-none d-flex align-items-center gap-2 mb-4">
                <div class="brand-mark">134</div>
                <div class="fw-bold">CBTis 134 · Vinculación</div>
            </div>
            <?php require base_path('app/Views/partials/alerts.php') ?>
            <?= $content ?>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
