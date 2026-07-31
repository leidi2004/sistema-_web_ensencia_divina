<?php

/**
 * Convierte texto UTF-8 a Windows-1252, compatible con las fuentes básicas de FPDF.
 */
function textoPdf(string $texto): string
{
    $convertido = iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto);
    return $convertido !== false ? $convertido : $texto;
}

class ReporteVentasPDF extends FPDF
{
    public string $tituloReporte = 'Reporte de ventas';
    public string $periodoReporte = '';
    public string $logoPath = '';

    public function Header(): void
    {
        if ($this->logoPath !== '' && is_file($this->logoPath)) {
            $this->Image($this->logoPath, 12, 8, 24);
        }

        $this->SetFont('Arial', 'B', 17);
        $this->SetTextColor(11, 31, 58);
        $this->Cell(0, 8, textoPdf('ESENCIA DIVINA'), 0, 1, 'C');

        $this->SetFont('Arial', 'B', 13);
        $this->Cell(0, 7, textoPdf($this->tituloReporte), 0, 1, 'C');

        if ($this->periodoReporte !== '') {
            $this->SetFont('Arial', '', 9);
            $this->SetTextColor(80, 80, 80);
            $this->Cell(0, 5, textoPdf($this->periodoReporte), 0, 1, 'C');
        }

        $this->Ln(2);
        $this->SetDrawColor(201, 162, 75);
        $this->SetLineWidth(0.6);
        $this->Line(10, $this->GetY(), 287, $this->GetY());
        $this->Ln(5);
    }

    public function Footer(): void
    {
        $this->SetY(-12);
        $this->SetDrawColor(210, 210, 210);
        $this->Line(10, $this->GetY(), 287, $this->GetY());
        $this->Ln(2);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(
            0,
            5,
            textoPdf('Generado el ' . date('d/m/Y H:i') . '  |  Página ' . $this->PageNo()),
            0,
            0,
            'C'
        );
    }

    public function encabezadoTabla(): void
    {
        $this->SetFillColor(11, 31, 58);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(190, 190, 190);
        $this->SetFont('Arial', 'B', 9);

        $this->Cell(18, 8, 'ID', 1, 0, 'C', true);
        $this->Cell(36, 8, 'Fecha', 1, 0, 'C', true);
        $this->Cell(85, 8, 'Cliente', 1, 0, 'C', true);
        $this->Cell(72, 8, 'Usuario', 1, 0, 'C', true);
        $this->Cell(35, 8, 'Total', 1, 1, 'C', true);
    }

    /**
     * Imprime una venta y agrega una página nueva cuando sea necesario.
     *
     * @param array<string, mixed> $venta
     */
    public function filaVenta(array $venta, bool $relleno): void
    {
        if ($this->GetY() > 185) {
            $this->AddPage();
            $this->encabezadoTabla();
        }

        if ($relleno) {
            $this->SetFillColor(246, 248, 252);
        } else {
            $this->SetFillColor(255, 255, 255);
        }

        $this->SetTextColor(35, 35, 35);
        $this->SetFont('Arial', '', 9);

        $fecha = date('d/m/Y H:i', strtotime((string) $venta['fecha_venta']));
        $cliente = textoPdf(mb_strimwidth((string) $venta['nombre_cliente'], 0, 46, '...'));
        $usuario = textoPdf(mb_strimwidth((string) $venta['usuario'], 0, 38, '...'));
        $total = 'S/ ' . number_format((float) $venta['total'], 2, '.', ',');

        $this->Cell(18, 8, (string) $venta['id_venta'], 1, 0, 'C', true);
        $this->Cell(36, 8, $fecha, 1, 0, 'C', true);
        $this->Cell(85, 8, $cliente, 1, 0, 'L', true);
        $this->Cell(72, 8, $usuario, 1, 0, 'L', true);
        $this->Cell(35, 8, $total, 1, 1, 'R', true);
    }

    public function resumen(int $cantidad, float $total): void
    {
        if ($this->GetY() > 180) {
            $this->AddPage();
        }

        $this->Ln(5);
        $this->SetFillColor(245, 236, 215);
        $this->SetTextColor(11, 31, 58);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(123, 9, textoPdf('Cantidad de ventas: ' . $cantidad), 1, 0, 'L', true);
        $this->Cell(
            123,
            9,
            textoPdf('Total general: S/ ' . number_format($total, 2, '.', ',')),
            1,
            1,
            'R',
            true
        );
    }
}
