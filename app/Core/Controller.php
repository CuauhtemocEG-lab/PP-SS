<?php

namespace App\Core;

abstract class Controller
{
    public function __construct(protected Request $request)
    {
    }

    protected function view(string $view, array $data = [], ?string $layout = 'layouts/app'): void
    {
        echo View::render($view, $data, $layout);
        Session::forget('_old_input');
    }

    protected function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    /** Regresa al formulario con errores y los datos capturados. */
    protected function backWithErrors(array $errors, string $to): never
    {
        $input = array_filter($this->request->all(), fn ($k) => !str_contains((string) $k, 'password') && $k !== '_token', ARRAY_FILTER_USE_KEY);
        Session::flash('_old_input', $input);
        Session::flash('danger', $errors);
        redirect($to);
    }

    protected function abort(int $code, string $message = ''): never
    {
        (new Router())->abort($code, $message ?: 'No encontrado.', $this->request);
    }

    /** Envía un archivo al navegador (descarga o en línea). */
    protected function sendFile(string $path, string $downloadName, string $mime, bool $inline = false): never
    {
        if (!is_file($path)) {
            $this->abort(404, 'El archivo no existe o fue eliminado.');
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        $disposition = $inline ? 'inline' : 'attachment';
        header("Content-Disposition: {$disposition}; filename=\"" . addslashes($downloadName) . "\"; filename*=UTF-8''" . rawurlencode($downloadName));
        readfile($path);
        exit;
    }
}
