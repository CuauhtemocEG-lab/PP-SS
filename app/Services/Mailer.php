<?php

namespace App\Services;

use App\Core\View;
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

/** Envío de correos con la plantilla institucional. Credenciales en .env (MAIL_*). */
class Mailer
{
    /**
     * @param array $adjuntos lista de ['ruta' => ..., 'nombre' => ...]
     * @throws \RuntimeException si el correo no se pudo enviar
     */
    public static function enviar(string $correo, string $nombre, string $asunto, string $cuerpoHtml, array $adjuntos = []): void
    {
        $c = config('mail');
        if (empty($c['host'])) {
            throw new \RuntimeException('El servidor de correo no está configurado (revisa MAIL_HOST en el archivo .env).');
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->Host = $c['host'];
            $mail->Port = $c['port'];
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = $c['encryption'] === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $c['username'];
            $mail->Password = $c['password'];
            $mail->setFrom($c['from_address'] ?: $c['username'], $c['from_name']);
            $mail->addAddress($correo, $nombre);
            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body = View::render('emails/plantilla', ['asunto' => $asunto, 'nombre' => $nombre, 'cuerpo' => $cuerpoHtml], null);
            $mail->AltBody = trim(strip_tags(str_replace(['<br>', '<br />', '</p>'], "\n", $cuerpoHtml)));
            foreach ($adjuntos as $a) {
                $mail->addAttachment($a['ruta'], $a['nombre']);
            }
            $mail->send();
        } catch (MailException $e) {
            error_log('[Mailer] ' . $mail->ErrorInfo);
            throw new \RuntimeException('No se pudo enviar el correo. Intenta más tarde o contacta al Departamento de Vinculación.');
        }
    }
}
