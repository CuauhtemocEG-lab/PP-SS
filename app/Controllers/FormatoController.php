<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Upload;
use App\Models\Formato;

/** Plantillas Word (.docx) con las que se generan cartas y convenios. */
class FormatoController extends Controller
{
    /** Formatos que puede administrar el usuario actual. */
    private function permitidos(): array
    {
        return array_filter(Formato::TIPOS, fn ($f) => Auth::is(Auth::ADMIN) || $f[2] === 'ss');
    }

    public function index(): void
    {
        $this->view('formatos/index', ['titulo' => 'Formatos', 'tipos' => $this->permitidos(), 'actuales' => Formato::todos()]);
    }

    private function validarCampo(string $campo): void
    {
        if (!array_key_exists($campo, $this->permitidos())) {
            $this->abort(403, 'No puedes administrar este formato.');
        }
    }

    public function subir(string $campo): void
    {
        $this->validarCampo($campo);
        $file = $this->request->file('plantilla');
        if (!$file) {
            $this->backWithErrors(['Selecciona un archivo .docx.'], '/formatos');
        }
        try {
            $nombre = Upload::store($file, storage_path('plantillas'), $campo . '_' . date('Ymd_His'), Upload::DOCX, 10);
        } catch (\RuntimeException $e) {
            $this->backWithErrors([$e->getMessage()], '/formatos');
        }
        $anterior = Formato::archivo($campo);
        Formato::actualizar($campo, $nombre);
        // Se conserva la plantilla anterior solo si otro formato la usa.
        if ($anterior && !in_array($anterior, Formato::todos(), true)) {
            @unlink(storage_path('plantillas/' . basename($anterior)));
        }
        [$doc, $programa] = Formato::TIPOS[$campo];
        flash('success', "Se actualizó el formato: {$doc} ({$programa}).");
        redirect('/formatos');
    }

    public function descargar(string $campo): void
    {
        $this->validarCampo($campo);
        $ruta = Formato::ruta($campo);
        if (!$ruta) {
            $this->abort(404, 'Aún no se ha subido este formato.');
        }
        $this->sendFile($ruta, basename($ruta), Upload::DOCX['docx']);
    }
}
