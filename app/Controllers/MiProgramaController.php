<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\Alumno;
use App\Models\Empresa;
use App\Models\Programa;

/** Registro del alumno en Prácticas Profesionales / Servicio Social y entrega de informes. */
class MiProgramaController extends Controller
{
    private function matricula(): string
    {
        return Auth::user()['usuario'];
    }

    public function registro(string $programa): void
    {
        $p = Programa::of($programa);
        $alumno = Alumno::findByUsuarioId((int) Auth::id());
        $registro = $p->registro($this->matricula());
        $tieneInformes = (bool) array_filter($p->rangoInformes(), fn ($n) => !empty($registro["informe_{$n}"]));

        $this->view('programa/registro', [
            'titulo' => "Registro a {$p->nombre}",
            'p' => $p,
            'alumno' => $alumno,
            'datosCompletos' => Alumno::datosCompletos($alumno),
            'registro' => $registro,
            'inscrito' => $p->estaRegistrado($registro),
            'bloqueado' => $tieneInformes,
            'empresas' => Empresa::conConvenio(),
            'fechas' => $p->fechas(),
            'accion' => url("{$p->slug}/registro"),
        ]);
    }

    public function guardarRegistro(string $programa): void
    {
        $p = Programa::of($programa);
        $volver = "/{$p->slug}/registro";
        $alumno = Alumno::findByUsuarioId((int) Auth::id());
        if (!Alumno::datosCompletos($alumno)) {
            flash('warning', 'Primero captura tus datos personales.');
            redirect('/mis-datos');
        }
        $registro = $p->registro($this->matricula());
        foreach ($p->rangoInformes() as $n) {
            if (!empty($registro["informe_{$n}"])) {
                flash('warning', 'Ya entregaste informes; para cambiar tu registro acude al Departamento de Vinculación.');
                redirect($volver);
            }
        }

        $d = $this->request->only(['id_convenio', 'grado_tutor', 'nombre_tutor', 'cargo_tutor', 'area']);
        $errors = self::validarRegistro($d);
        if ($errors) {
            $this->backWithErrors(array_values($errors), $volver);
        }
        $p->guardarRegistro($this->matricula(), $d);
        flash('success', "Tu registro a {$p->nombre} se guardó correctamente.");
        redirect($volver);
    }

    public static function validarRegistro(array $d): array
    {
        $errors = Validator::make($d, [
            'id_convenio' => 'required|numeric',
            'grado_tutor' => 'required|in:grados',
            'nombre_tutor' => 'required|max:120',
            'cargo_tutor' => 'required|max:80',
            'area' => 'required|max:120',
        ], [
            'id_convenio' => 'La empresa', 'grado_tutor' => 'El grado del responsable', 'nombre_tutor' => 'El nombre del responsable',
            'cargo_tutor' => 'El cargo del responsable', 'area' => 'El área',
        ]);
        if (!isset($errors['id_convenio'])) {
            $empresa = Empresa::find((int) $d['id_convenio']);
            if (!$empresa || !$empresa['id_convenio']) {
                $errors['id_convenio'] = 'La empresa seleccionada no tiene convenio vigente.';
            }
        }
        return $errors;
    }

    // ------------------------------------------------------------- informes

    private function registroInscrito(Programa $p): array
    {
        $registro = $p->registro($this->matricula());
        if (!$p->estaRegistrado($registro)) {
            flash('warning', "Primero regístrate en {$p->nombre}.");
            redirect("/{$p->slug}/registro");
        }
        return $registro;
    }

    public function informes(string $programa): void
    {
        $p = Programa::of($programa);
        $this->view('programa/mis-informes', [
            'titulo' => "Informes de {$p->nombre}",
            'p' => $p,
            'registro' => $this->registroInscrito($p),
            'fechas' => $p->fechas(),
        ]);
    }

    public function subirInforme(string $programa, string $n): void
    {
        $p = Programa::of($programa);
        $n = (int) $n;
        $p->validarNumero($n);
        $registro = $this->registroInscrito($p);
        $volver = "/{$p->slug}/informes";

        if (!$p->informeDisponible($n)) {
            $this->backWithErrors(['Aún no es fecha de entrega de este informe.'], $volver);
        }
        if (!empty($registro["informe_{$n}"])) {
            $this->backWithErrors(['Ya entregaste este informe. Si necesitas reemplazarlo, elimínalo primero.'], $volver);
        }
        $archivo = $this->request->file('informe');
        if (!$archivo) {
            $this->backWithErrors(['Selecciona el archivo PDF del informe.'], $volver);
        }
        try {
            $nombre = Upload::store($archivo, $p->dirInformes(), "{$this->matricula()}_informe{$n}_" . time(), Upload::PDF);
        } catch (\RuntimeException $e) {
            $this->backWithErrors([$e->getMessage()], $volver);
        }
        $p->guardarInforme($this->matricula(), $n, "{$p->tipo}/{$nombre}");
        flash('success', $p->nombreInforme($n) . ' se entregó correctamente. Quedó en revisión.');
        redirect($volver);
    }

    public function eliminarInforme(string $programa, string $n): void
    {
        $p = Programa::of($programa);
        $n = (int) $n;
        $p->validarNumero($n);
        $registro = $this->registroInscrito($p);
        if (($registro["statusInforme{$n}"] ?? '') === 'Correcto') {
            flash('warning', 'Este informe ya fue aprobado y no se puede eliminar.');
        } else {
            $p->eliminarInforme($this->matricula(), $n);
            flash('success', $p->nombreInforme($n) . ' se eliminó. Puedes subir una nueva versión.');
        }
        redirect("/{$p->slug}/informes");
    }

    public function verInforme(string $programa, string $n): void
    {
        $p = Programa::of($programa);
        $n = (int) $n;
        $p->validarNumero($n);
        $registro = $this->registroInscrito($p);
        $archivo = $registro["informe_{$n}"] ?? null;
        if (!$archivo) {
            $this->abort(404, 'El informe no existe.');
        }
        $this->sendFile($p->rutaInforme($archivo, $n), "Informe{$n}_{$this->matricula()}.pdf", 'application/pdf', true);
    }
}
