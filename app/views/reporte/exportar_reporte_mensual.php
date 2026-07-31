<?php
ob_start();

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles(['ADMINISTRADOR']);

$anio = filter_input(INPUT_GET, 'anio', FILTER_VALIDATE_INT);
$anioActual = (int) date('Y');
$anio = $anio ?: $anioActual;

if ($anio < 2000 || $anio > $anioActual + 1) {
    http_response_code(400);
    exit('El año seleccionado no es válido.');
}

$tipo = strtolower(trim((string) ($_GET['tipo'] ?? 'pdf')));
if ($tipo === 'xls') {
    $tipo = 'excel';
}

if (!in_array($tipo, ['pdf', 'excel'], true)) {
    http_response_code(400);
    exit('El formato de exportación no es válido.');
}

$meses = [
    1 => 'Enero',
    2 => 'Febrero',
    3 => 'Marzo',
    4 => 'Abril',
    5 => 'Mayo',
    6 => 'Junio',
    7 => 'Julio',
    8 => 'Agosto',
    9 => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
    12 => 'Diciembre',
];

$ventasPorMes = [];
foreach ($meses as $numero => $nombre) {
    $ventasPorMes[$numero] = [
        'mes' => $nombre,
        'cantidad' => 0,
        'total' => 0.0,
    ];
}

$sql = "
    SELECT
        MONTH(fecha_venta) AS numero_mes,
        COUNT(*) AS cantidad_ventas,
        COALESCE(SUM(total), 0) AS total_vendido
    FROM ventas
    WHERE YEAR(fecha_venta) = :anio
    GROUP BY MONTH(fecha_venta)
    ORDER BY MONTH(fecha_venta)
";

$stmt = $pdo->prepare($sql);
$stmt->execute([':anio' => $anio]);

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
    $numeroMes = (int) $fila['numero_mes'];

    if (isset($ventasPorMes[$numeroMes])) {
        $ventasPorMes[$numeroMes]['cantidad'] = (int) $fila['cantidad_ventas'];
        $ventasPorMes[$numeroMes]['total'] = (float) $fila['total_vendido'];
    }
}

$totalVentas = array_sum(array_column($ventasPorMes, 'cantidad'));
$totalAnual = array_sum(array_column($ventasPorMes, 'total'));
$promedioMensual = $totalAnual / 12;
$mejorMes = 'Sin ventas';
$mayorMonto = 0.0;

foreach ($ventasPorMes as $fila) {
    if ($fila['total'] > $mayorMonto) {
        $mayorMonto = $fila['total'];
        $mejorMes = $fila['mes'];
    }
}

$nombreBase = 'Resumen_Ventas_Mensuales_' . $anio;

if ($tipo === 'excel') {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $nombreBase . '.xls"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');

    echo "\xEF\xBB\xBF";
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title><?php echo htmlspecialchars($nombreBase, ENT_QUOTES, 'UTF-8'); ?></title>
        <style>
            body { font-family: Arial, sans-serif; }
            h1 { color: #0b1f3a; }
            table { border-collapse: collapse; width: 100%; }
            th { background: #0b1f3a; color: #fff; }
            th, td { border: 1px solid #888; padding: 7px; }
            .numero { text-align: right; }
            .resumen { margin-top: 18px; width: 60%; }
            .resumen th { background: #c9a24b; color: #0b1f3a; }
        </style>
    </head>
    <body>
        <h1>Esencia Divina - Resumen de ventas mensuales <?php echo $anio; ?></h1>

        <table>
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Mes</th>
                    <th>Cantidad de ventas</th>
                    <th>Total vendido (S/)</th>
                    <th>Participación anual</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventasPorMes as $numero => $fila): ?>
                    <?php $porcentaje = $totalAnual > 0 ? ($fila['total'] / $totalAnual) * 100 : 0; ?>
                    <tr>
                        <td><?php echo $numero; ?></td>
                        <td><?php echo htmlspecialchars($fila['mes'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="numero"><?php echo $fila['cantidad']; ?></td>
                        <td class="numero"><?php echo number_format($fila['total'], 2, '.', ''); ?></td>
                        <td class="numero"><?php echo number_format($porcentaje, 2, '.', ''); ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <table class="resumen">
            <tr><th>Indicador</th><th>Resultado</th></tr>
            <tr><td>Total de ventas</td><td class="numero"><?php echo $totalVentas; ?></td></tr>
            <tr><td>Total anual</td><td class="numero">S/ <?php echo number_format($totalAnual, 2, '.', ''); ?></td></tr>
            <tr><td>Promedio mensual</td><td class="numero">S/ <?php echo number_format($promedioMensual, 2, '.', ''); ?></td></tr>
            <tr><td>Mes con mayor venta</td><td><?php echo htmlspecialchars($mejorMes, ENT_QUOTES, 'UTF-8'); ?></td></tr>
        </table>
    </body>
    </html>
    <?php
    exit;
}

if (!defined('FPDF_FONTPATH')) {
    define('FPDF_FONTPATH', dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'font' . DIRECTORY_SEPARATOR);
}

require_once dirname(__DIR__, 3) . '/fpdf.php';
require_once __DIR__ . '/reporte_pdf_util.php';

class ReporteMensualPDF extends FPDF
{
    public string $logoPath = '';
    public int $anio = 0;

    public function Header(): void
    {
        if ($this->logoPath !== '' && is_file($this->logoPath)) {
            $this->Image($this->logoPath, 14, 8, 24);
        }

        $this->SetTextColor(11, 31, 58);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 8, textoPdf('ESENCIA DIVINA'), 0, 1, 'C');
        $this->SetFont('Arial', 'B', 13);
        $this->Cell(0, 7, textoPdf('Resumen de ventas mensuales - ' . $this->anio), 0, 1, 'C');
        $this->Ln(3);
        $this->SetDrawColor(201, 162, 75);
        $this->SetLineWidth(0.6);
        $this->Line(12, $this->GetY(), 285, $this->GetY());
        $this->Ln(6);
    }

    public function Footer(): void
    {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 5, textoPdf('Generado el ' . date('d/m/Y H:i') . ' | Página ' . $this->PageNo()), 0, 0, 'C');
    }
}

$pdf = new ReporteMensualPDF('L', 'mm', 'A4');
$pdf->anio = $anio;
$pdf->logoPath = dirname(__DIR__, 3) . '/public/images/logo-redondo_esenciadivina.png';
$pdf->SetMargins(20, 14, 20);
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();

$pdf->SetFillColor(11, 31, 58);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(18, 9, 'N.', 1, 0, 'C', true);
$pdf->Cell(70, 9, 'Mes', 1, 0, 'C', true);
$pdf->Cell(50, 9, 'Cantidad de ventas', 1, 0, 'C', true);
$pdf->Cell(62, 9, 'Total vendido', 1, 0, 'C', true);
$pdf->Cell(42, 9, 'Participacion', 1, 1, 'C', true);

$pdf->SetTextColor(35, 35, 35);
$pdf->SetFont('Arial', '', 9);
$relleno = false;

foreach ($ventasPorMes as $numero => $fila) {
    $pdf->SetFillColor($relleno ? 245 : 255, $relleno ? 247 : 255, $relleno ? 251 : 255);
    $porcentaje = $totalAnual > 0 ? ($fila['total'] / $totalAnual) * 100 : 0;

    $pdf->Cell(18, 8, (string) $numero, 1, 0, 'C', true);
    $pdf->Cell(70, 8, textoPdf($fila['mes']), 1, 0, 'L', true);
    $pdf->Cell(50, 8, (string) $fila['cantidad'], 1, 0, 'C', true);
    $pdf->Cell(62, 8, 'S/ ' . number_format($fila['total'], 2, '.', ','), 1, 0, 'R', true);
    $pdf->Cell(42, 8, number_format($porcentaje, 2) . '%', 1, 1, 'R', true);

    $relleno = !$relleno;
}

$pdf->Ln(6);
$pdf->SetFillColor(245, 236, 215);
$pdf->SetTextColor(11, 31, 58);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(121, 9, textoPdf('Cantidad total de ventas: ' . $totalVentas), 1, 0, 'L', true);
$pdf->Cell(121, 9, textoPdf('Total anual: S/ ' . number_format($totalAnual, 2, '.', ',')), 1, 1, 'R', true);
$pdf->Cell(121, 9, textoPdf('Promedio mensual: S/ ' . number_format($promedioMensual, 2, '.', ',')), 1, 0, 'L', true);
$pdf->Cell(121, 9, textoPdf('Mes con mayor venta: ' . $mejorMes), 1, 1, 'R', true);

while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdf->Output('D', $nombreBase . '.pdf');
exit;
