<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\Alumno;
use App\Models\Empresa;
use App\Models\Programa;
use App\Services\Documentos;

/**
 * Administración de Prácticas Profesionales y Servicio Social:
 * periodos, alumnos inscritos, cartas de presentación/liberación e informes.
 */
class ProgramaController extends Controller
{
    // ------------------------------------------------------------- fechas

    public function fechas(string $programa): void
    {
        $p = Programa::of($programa);
        $this->view('programa/fechas', ['titulo' => "Periodo de {$p->nombre}", 'p' => $p, 'fechas' => $p->fechas()]);
    }

    public function guardarFechas(string $programa): void
    {
        $p = Programa::of($programa);
        $d = $this->request->only($p->camposFecha());
        $reglas = array_fill_keys($p->camposFecha(), 'required|date');
        $etiquetas = ['fecha_inicio' => 'La fecha de inicio', 'fecha_termino' => 'La fecha de término'];
        foreach ($p->rangoInformes() as $n) {
            $etiquetas["fecha_informe_{$n}"] = 'La fecha de ' . mb_strtolower($p->nombreInforme($n));
        }
        $errors = Validator::make($d, $reglas, $etiquetas);
        if (!$errors && strtotime($d['fecha_termino']) <= strtotime($d['fecha_inicio'])) {
            $errors[] = 'La fecha de término debe ser posterior a la de inicio.';
        }
        if ($errors) {
            $this->backWithErrors(array_values($errors), "/{$p->slug}/fechas");
        }
        $p->guardarFechas($d);
        flash('success', 'Las fechas se guardaron correctamente.');
        redirect("/{$p->slug}/fechas");
    }

    // ------------------------------------------------------------- alumnos inscritos

    public function alumnos(string $programa): void
    {
        $p = Programa::of($programa);
        $this->view('programa/alumnos', ['titulo' => "Alumnos en {$p->nombre}", 'p' => $p]);
    }

    private function registro(Programa $p, string $matricula): array
    {
        $r = $p->registro($matricula);
        if (!$r) {
            $this->abort(404, 'El alumno no existe.');
        }
        return $r;
    }

    public function editar(string $programa, string $matricula): void
    {
        $p = Programa::of($programa);
        $registro = $this->registro($p, $matricula);
        $this->view('programa/registro', [
            'titulo' => "Editar registro de {$p->nombre}",
            'p' => $p,
            'alumno' => Alumno::findByMatricula($matricula),
            'datosCompletos' => true,
            'registro' => $registro,
            'inscrito' => $p->estaRegistrado($registro),
            'bloqueado' => false,
            'empresas' => Empresa::conConvenio(),
            'fechas' => $p->fechas(),
            'accion' => url("{$p->slug}/alumnos/{$matricula}/editar"),
            'modoAdmin' => true,
        ]);
    }

    public function actualizar(string $programa, string $matricula): void
    {
        $p = Programa::of($programa);
        $this->registro($p, $matricula);
        $d = $this->request->only(['id_convenio', 'grado_tutor', 'nombre_tutor', 'cargo_tutor', 'area']);
        $errors = MiProgramaController::validarRegistro($d);
        if ($errors) {
            $this->backWithErrors(array_values($errors), "/{$p->slug}/alumnos/{$matricula}/editar");
        }
        $p->guardarRegistro($matricula, $d);
        flash('success', "Se actualizó el registro del alumno en {$p->nombre}.");
        redirect("/{$p->slug}/alumnos");
    }

    public function reiniciar(string $programa, string $matricula): void
    {
        $p = Programa::of($programa);
        $this->registro($p, $matricula);
        $p->reiniciar($matricula);
        flash('success', "El alumno {$matricula} fue dado de baja de {$p->nombre}; sus informes se eliminaron.");
        redirect("/{$p->slug}/alumnos");
    }

    public function carta(string $programa, string $matricula): void
    {
        $p = Programa::of($programa);
        $r = $this->registro($p, $matricula);
        if (!$p->estaRegistrado($r)) {
            $this->abort(404, 'El alumno no está registrado en el programa.');
        }
        $this->descargarDocumento(fn () => Documentos::cartaPresentacion($p, $r), "CartaPresentacion{$p->tipo}_{$matricula}.docx", "/{$p->slug}/alumnos");
    }

    public function liberacion(string $programa, string $matricula): void
    {
        $p = Programa::of($programa);
        $r = $this->registro($p, $matricula);
        $this->descargarDocumento(fn () => Documentos::cartaLiberacion($p, $r), "Liberacion{$p->tipo}_{$matricula}.docx", "/{$p->slug}/informes");
    }

    private function descargarDocumento(callable $generar, string $nombre, string $volver): void
    {
        try {
            $archivo = $generar();
        } catch (\RuntimeException $e) {
            flash('danger', $e->getMessage());
            redirect($volver);
        }
        $this->sendFile($archivo, $nombre, Upload::DOCX['docx']);
    }

    // ------------------------------------------------------------- informes

    public function informes(string $programa): void
    {
        $p = Programa::of($programa);
        $this->view('programa/informes', ['titulo' => "Informes de {$p->nombre}", 'p' => $p]);
    }

    public function verInforme(string $programa, string $matricula, string $n): void
    {
        $p = Programa::of($programa);
        $n = (int) $n;
        $p->validarNumero($n);
        $r = $this->registro($p, $matricula);
        if (empty($r["informe_{$n}"])) {
            $this->abort(404, 'El alumno aún no entrega este informe.');
        }
        $this->view('programa/revisar-informe', [
            'titulo' => $p->nombreInforme($n) . ' · ' . nombre_completo($r),
            'p' => $p,
            'n' => $n,
            'r' => $r,
        ]);
    }

    public function archivoInforme(string $programa, string $matricula, string $n): void
    {
        $p = Programa::of($programa);
        $n = (int) $n;
        $p->validarNumero($n);
        $r = $this->registro($p, $matricula);
        if (empty($r["informe_{$n}"])) {
            $this->abort(404, 'El informe no existe.');
        }
        $this->sendFile($p->rutaInforme($r["informe_{$n}"], $n), "Informe{$n}_{$matricula}.pdf", 'application/pdf', true);
    }

    public function estatus(string $programa, string $matricula, string $n): void
    {
        $p = Programa::of($programa);
        $n = (int) $n;
        $p->validarNumero($n);
        $this->registro($p, $matricula);
        $estatus = (string) $this->request->input('estatus', '');
        if (!in_array($estatus, config('catalogos.estatus_informe'), true)) {
            flash('danger', 'Selecciona un estatus válido.');
        } else {
            $p->cambiarEstatus($matricula, $n, $estatus);
            flash('success', 'Estatus actualizado a "' . ($estatus === 'En Revision' ? 'En revisión' : $estatus) . '".');
        }
        redirect("/{$p->slug}/informes/{$matricula}/{$n}");
    }
}
