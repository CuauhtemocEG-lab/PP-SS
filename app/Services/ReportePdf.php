<?php

namespace App\Services;

use FPDF;

/**
 * Reporte PDF con encabezado y pie institucional (logos en resources/img/reportes).
 * Construye tablas simples a partir de columnas [titulo => ancho].
 */
class ReportePdf extends FPDF
{
    private array $columnas = [];

    public function __construct(private string $titulo, string $orientacion = 'P', private ?string $subtitulo = null)
    {
        parent::__construct($orientacion, 'mm', 'Letter');
        $this->SetTitle(pdf_text($titulo), false);
        $this->SetAuthor('CBTis 134');
        $this->SetMargins(10, 38, 10);
        $this->SetAutoPageBreak(true, 28);
        $this->AliasNbPages();
        $this->AddPage();
    }

    public function Header(): void
    {
        $img = resource_path('img/reportes');
        $ancho = $this->GetPageWidth();
        if (is_file("{$img}/logo.png")) {
            $this->Image("{$img}/logo.png", 10, 10, 85);
        }
        if (is_file("{$img}/nombre2.png")) {
            $this->Image("{$img}/nombre2.png", $ancho - 105, 12, 95);
        }
        $this->SetY(27);
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(20, 70, 40);
        $this->Cell(0, 6, pdf_text(mb_strtoupper($this->titulo)), 0, 1, 'C');
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(90, 90, 90);
        $linea = 'Generado el ' . fecha_es(date('Y-m-d')) . ' a las ' . date('H:i');
        if ($this->subtitulo) {
            $linea = $this->subtitulo . '   ·   ' . $linea;
        }
        $this->Cell(0, 4, pdf_text($linea), 0, 1, 'C');
        $this->Ln(2);
        if ($this->columnas && $this->PageNo() > 1) {
            $this->encabezadoTabla();
        }
    }

    public function Footer(): void
    {
        $img = resource_path('img/reportes/abajo.png');
        if (is_file($img)) {
            $ancho = min(186, $this->GetPageWidth() - 30);
            $this->Image($img, ($this->GetPageWidth() - $ancho) / 2, $this->GetPageHeight() - 22, $ancho);
        }
        $this->SetY(-10);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 5, pdf_text('Página ' . $this->PageNo() . ' de {nb}'), 0, 0, 'R');
    }

    /** @param array<string,int> $columnas título => ancho en mm */
    public function tabla(array $columnas, iterable $filas): self
    {
        $this->columnas = $columnas;
        $this->encabezadoTabla();
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(30, 30, 30);
        $i = 0;
        foreach ($filas as $fila) {
            $this->SetFillColor(...($i++ % 2 ? [244, 248, 245] : [255, 255, 255]));
            $j = 0;
            foreach ($columnas as $ancho) {
                $texto = pdf_text(mb_strtoupper((string) ($fila[$j++] ?? '')));
                while ($this->GetStringWidth($texto) > $ancho - 2 && strlen($texto) > 3) {
                    $texto = substr($texto, 0, -4) . '...';
                }
                $this->Cell($ancho, 7, $texto, 1, 0, 'C', true);
            }
            $this->Ln();
        }
        if ($i === 0) {
            $this->Cell(array_sum($columnas), 10, pdf_text('Sin registros'), 1, 1, 'C');
        }
        $this->Ln(3);
        $this->SetFont('Arial', 'B', 9);
        $this->Cell(0, 6, pdf_text("Total de registros: {$i}"), 0, 1, 'R');
        return $this;
    }

    private function encabezadoTabla(): void
    {
        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(24, 120, 60);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(200, 210, 200);
        $x = ($this->GetPageWidth() - array_sum($this->columnas)) / 2;
        $this->SetX($x);
        $this->lMargin = $x;
        foreach ($this->columnas as $titulo => $ancho) {
            $this->Cell($ancho, 8, pdf_text($titulo), 1, 0, 'C', true);
        }
        $this->Ln();
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(30, 30, 30);
    }

    public function descargar(string $nombre): never
    {
        $this->Output('D', $nombre, true);
        exit;
    }
}
