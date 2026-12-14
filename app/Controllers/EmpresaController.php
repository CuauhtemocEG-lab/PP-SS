<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\Empresa;

/** Catálogo de empresas (Departamento de Vinculación). */
class EmpresaController extends Controller
{
    public function index(): void
    {
        $this->view('empresas/index', ['titulo' => 'Empresas']);
    }

    public function create(): void
    {
        $this->view('empresas/form', ['titulo' => 'Nueva empresa', 'empresa' => [], 'accion' => url('empresas/nueva')]);
    }

    public function store(): void
    {
        $d = $this->request->only(Empresa::CAMPOS);
        $errors = Empresa::validar($d);
        if (!isset($errors['nombre_empresa']) && Empresa::existeNombre($d['nombre_empresa'])) {
            $errors['nombre_empresa'] = 'Ya existe una empresa con ese nombre.';
        }
        if ($errors) {
            $this->backWithErrors(array_values($errors), '/empresas/nueva');
        }
        $id = Empresa::crear($d);
        $this->guardarSat($id, null, '/empresas/nueva');
        flash('success', 'La empresa se registró correctamente.');
        redirect('/empresas');
    }

    /** Alta rápida desde el modal (solo nombre y clasificación). */
    public function quickStore(): void
    {
        $d = $this->request->only(['nombre_empresa', 'tipo_org', 'giro_org', 'tamanio_org', 'sector']);
        $errors = Validator::make($d, [
            'nombre_empresa' => 'required|max:200',
            'tipo_org' => 'required|in:tipos_org',
            'giro_org' => 'required|in:giros_org',
            'tamanio_org' => 'required|in:tamanios_org',
            'sector' => 'required|in:sectores',
        ], ['nombre_empresa' => 'El nombre', 'tipo_org' => 'El tipo', 'giro_org' => 'El giro', 'tamanio_org' => 'El tamaño', 'sector' => 'El sector']);
        if (!isset($errors['nombre_empresa']) && Empresa::existeNombre($d['nombre_empresa'])) {
            $errors['nombre_empresa'] = 'Ya existe una empresa con ese nombre.';
        }
        if ($errors) {
            $this->json(['ok' => false, 'message' => implode(' ', $errors)], 422);
        }
        Empresa::crear($d);
        $this->json(['ok' => true, 'message' => 'Empresa registrada. Completa sus datos antes de generar el convenio.']);
    }

    private function empresa(string $id): array
    {
        return Empresa::find((int) $id) ?? $this->abort(404, 'La empresa no existe.');
    }

    public function edit(string $id): void
    {
        $this->view('empresas/form', ['titulo' => 'Editar empresa', 'empresa' => $this->empresa($id), 'accion' => url("empresas/{$id}/editar")]);
    }

    public function update(string $id): void
    {
        $empresa = $this->empresa($id);
        $d = $this->request->only(Empresa::CAMPOS);
        $errors = Empresa::validar($d);
        if (!isset($errors['nombre_empresa']) && Empresa::existeNombre($d['nombre_empresa'], (int) $id)) {
            $errors['nombre_empresa'] = 'Ya existe otra empresa con ese nombre.';
        }
        if ($errors) {
            $this->backWithErrors(array_values($errors), "/empresas/{$id}/editar");
        }
        Empresa::actualizar((int) $id, $d);
        $this->guardarSat((int) $id, $empresa['archivo_sat'], "/empresas/{$id}/editar");
        flash('success', 'Los datos de la empresa se actualizaron.');
        redirect('/empresas');
    }

    private function guardarSat(int $id, ?string $anterior, string $volver): void
    {
        $file = $this->request->file('sat');
        if (!$file) {
            return;
        }
        try {
            $nombre = Upload::store($file, storage_path('sat'), "sat_{$id}_" . time(), Upload::PDF);
        } catch (\RuntimeException $e) {
            $this->backWithErrors([$e->getMessage()], $volver);
        }
        Empresa::actualizar($id, array_merge(Empresa::find($id) ?? [], ['archivo_sat' => $nombre]));
        if ($anterior) {
            @unlink(storage_path('sat/' . basename($anterior)));
        }
    }

    public function destroy(string $id): void
    {
        $empresa = $this->empresa($id);
        if ($empresa['archivo_sat']) {
            @unlink(storage_path('sat/' . basename($empresa['archivo_sat'])));
        }
        Empresa::eliminar((int) $id);
        flash('success', 'La empresa (y su convenio, si lo tenía) fue eliminada.');
        redirect('/empresas');
    }

    public function sat(string $id): void
    {
        $empresa = $this->empresa($id);
        if (!$empresa['archivo_sat']) {
            $this->abort(404, 'La empresa no tiene constancia del SAT.');
        }
        $this->sendFile(storage_path('sat/' . basename($empresa['archivo_sat'])), 'SAT_' . Upload::sanitize($empresa['nombre_empresa']) . '.pdf', 'application/pdf', true);
    }
}
