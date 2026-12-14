<?php

namespace App\Core;

/** Manejo seguro de archivos subidos (valida tipo real, tamaño y nombre). */
class Upload
{
    public const PDF = ['pdf' => 'application/pdf'];
    public const DOCX = ['docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

    /**
     * Guarda el archivo en $dir con el nombre $baseName + extensión. Devuelve el nombre final.
     * @throws \RuntimeException con un mensaje apto para el usuario
     */
    public static function store(array $file, string $dir, string $baseName, array $allowed, ?int $maxMb = null): string
    {
        $maxMb ??= (int) config('app.max_upload_mb', 2);
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException(match ($file['error'] ?? null) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "El archivo excede el tamaño permitido ({$maxMb} MB).",
                UPLOAD_ERR_NO_FILE => 'Selecciona un archivo.',
                default => 'No se pudo subir el archivo, intenta de nuevo.',
            });
        }
        if ($file['size'] > $maxMb * 1024 * 1024) {
            throw new \RuntimeException("El archivo excede el tamaño permitido ({$maxMb} MB).");
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $validMimes = array_values($allowed);
        // Algunos servidores reportan los .docx como application/zip
        if ($ext === 'docx' && in_array($mime, ['application/zip', 'application/octet-stream'], true)) {
            $mime = self::DOCX['docx'];
        }
        if (!array_key_exists($ext, $allowed) || !in_array($mime, $validMimes, true)) {
            throw new \RuntimeException('Tipo de archivo no permitido. Solo se aceptan: ' . strtoupper(implode(', ', array_keys($allowed))) . '.');
        }

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('No se pudo crear la carpeta de destino.');
        }
        $name = self::sanitize($baseName) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], rtrim($dir, '/') . '/' . $name)) {
            throw new \RuntimeException('No se pudo guardar el archivo en el servidor.');
        }
        return $name;
    }

    public static function sanitize(string $name): string
    {
        $name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name) ?: $name;
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $name);
        return trim($name, '._') ?: 'archivo';
    }
}
