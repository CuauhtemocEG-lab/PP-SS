<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title><?= e($asunto) ?></title></head>
<body style="margin:0;padding:24px;background:#f5f4f2;font-family:Arial,Helvetica,sans-serif;color:#2b2b2b">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ece8e5">
    <tr>
        <td style="background:#8a2142;padding:20px 28px;color:#fff">
            <div style="font-size:12px;opacity:.85">Subsecretaría de Educación Media Superior · UEMSTIS</div>
            <div style="font-size:18px;font-weight:bold;margin-top:4px"><?= e(config('app.plantel.nombre')) ?></div>
        </td>
    </tr>
    <tr>
        <td style="padding:28px">
            <h2 style="margin:0 0 6px;font-size:20px;color:#8a2142"><?= e($asunto) ?></h2>
            <p style="margin:0 0 18px;color:#777;font-size:14px">Hola <?= e($nombre) ?>:</p>
            <div style="font-size:14px;line-height:1.6">
                <?= str_replace('class="btn"', 'style="display:inline-block;background:#8a2142;color:#fff;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:bold"', $cuerpo) ?>
            </div>
        </td>
    </tr>
    <tr>
        <td style="background:#faf8f7;padding:18px 28px;font-size:11px;color:#888;border-top:1px solid #ece8e5">
            <strong style="color:#bc955c"><?= e(mb_strtoupper(config('app.plantel.lema'))) ?></strong><br>
            <?= e(config('app.plantel.direccion')) ?><br>
            Tels. <?= e(config('app.plantel.telefonos')) ?> · <?= e(config('app.plantel.correo')) ?>
        </td>
    </tr>
</table>
</body>
</html>
