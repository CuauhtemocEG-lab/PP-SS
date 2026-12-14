<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\Convenio;
use App\Models\Empresa;
use App\Services\Documentos;

/** Convenios de colaboración con empresas. */
class ConvenioController extends Controller
{
    public function index(): void
    {
        $this->view('convenios/index', ['titulo' => 'Convenios']);
    }

    private function empresa(string $id): array
    {
        return Empresa::find((int) $id) ?? $this->abort(404, 'La empresa no existe.');
    }

    public function form(string $id): void
    {
        $empresa = $this->empresa($id);
        $faltantes = array_filter(['grado', 'nombre_encargado', 'cargo', 'oficio', 'fecha', 'rfc', 'domicilio', 'correo'], fn ($c) => empty($empresa[$c]));
        $this->view('convenios/form', [
            'titulo' => $empresa['id_convenio'] ? 'Editar convenio' : 'Nuevo convenio',
            'empresa' => $empresa,
            'faltantes' => $faltantes,
        ]);
    }

    public function save(string $id): void
    {
        $this->empresa($id);
        $d = $this->request->only(['fecha_inicio', 'fecha_termino', 'denominar']);
        $errors = Validator::make($d, [
            'denominar' => 'required|max:200',
            'fecha_inicio' => 'required|date',
            'fecha_termino' => 'required|date',
        ], ['denominar' => 'La denominación', 'fecha_inicio' => 'La fecha de inicio', 'fecha_termino' => 'La fecha de término']);
        if (!$errors && strtotime($d['fecha_termino']) <= strtotime($d['fecha_inicio'])) {
            $errors[] = 'La fecha de término debe ser posterior a la de inicio.';
        }
        if ($errors) {
            $this->backWithErrors(array_values($errors), "/empresas/{$id}/convenio");
        }
        Convenio::guardar((int) $id, $d);
        flash('success', 'El convenio se guardó correctamente.');
        redirect('/convenios');
    }

    public function destroy(string $id): void
    {
        $this->empresa($id);
        Convenio::eliminar((int) $id);
        flash('success', 'El convenio fue eliminado. La empresa sigue registrada.');
        redirect('/convenios');
    }

    public function documento(string $id): void
    {
        $empresa = $this->empresa($id);
        if (!$empresa['id_convenio']) {
            $this->abort(404, 'La empresa no tiene convenio.');
        }
        try {
            $archivo = Documentos::convenio($empresa);
        } catch (\RuntimeException $e) {
            flash('danger', $e->getMessage());
            redirect('/convenios');
        }
        $this->sendFile($archivo, 'Convenio_' . Upload::sanitize($empresa['nombre_empresa']) . '.docx', Upload::DOCX['docx']);
    }
}
