<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Upload;
use App\Models\Empresa;

/** El alumno propone la empresa donde hará P.P. / S.S. para que Vinculación genere el convenio. */
class MiEmpresaController extends Controller
{
    public function show(): void
    {
        $empresa = Empresa::delUsuario((int) Auth::id());
        $this->view('empresas/form', [
            'titulo' => 'Registrar empresa',
            'empresa' => $empresa ? Empresa::find((int) $empresa['id_empresa']) : [],
            'accion' => url('mi-empresa'),
            'modoAlumno' => true,
        ]);
    }

    public function save(): void
    {
        $actual = Empresa::delUsuario((int) Auth::id());
        if ($actual && Empresa::find((int) $actual['id_empresa'])['id_convenio']) {
            flash('warning', 'La empresa ya tiene convenio; para hacer cambios acude al Departamento de Vinculación.');
            redirect('/mi-empresa');
        }

        $d = $this->request->only(Empresa::CAMPOS);
        $errors = Empresa::validar($d);
        if ($errors) {
            $this->backWithErrors(array_values($errors), '/mi-empresa');
        }

        $id = $actual ? (int) $actual['id_empresa'] : Empresa::crear($d, (int) Auth::id());
        if ($sat = $this->request->file('sat')) {
            try {
                $d['archivo_sat'] = Upload::store($sat, storage_path('sat'), "sat_{$id}_" . time(), Upload::PDF);
                if ($actual && $actual['archivo_sat']) {
                    @unlink(storage_path('sat/' . $actual['archivo_sat']));
                }
            } catch (\RuntimeException $e) {
                $this->backWithErrors([$e->getMessage()], '/mi-empresa');
            }
        }
        Empresa::actualizar($id, $d);

        flash('success', 'Los datos de la empresa se guardaron. El Departamento de Vinculación revisará la información para generar el convenio.');
        redirect('/mi-empresa');
    }
}
