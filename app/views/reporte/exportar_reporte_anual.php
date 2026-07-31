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

$sql = "
    SELECT
        v.id_venta,
        v.fecha_venta,
        c.nombre_cliente,
        u.nombres AS usuario,
        v.total
    FROM ventas AS v
    INNER JOIN clientes AS c
        ON v.id_cliente = c.id_cliente
    INNER JOIN usuarios AS u
        ON v.id_usuario = u.id_usuario
    WHERE YEAR(v.fecha_venta) = :anio
    ORDER BY v.fecha_venta ASC, v.id_venta ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([':anio' => $anio]);
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cantidadVentas = count($ventas);
$totalAnual = array_sum(array_map(static fn(array $venta): float => (float) $venta['total'], $ventas));
$promedioVenta = $cantidadVentas > 0 ? $totalAnual / $cantidadVentas : 0.0;
$ventaMayor = 0.0;

foreach ($ventas as $venta) {
    $ventaMayor = max($ventaMayor, (float) $venta['total']);
}

$nombreBase = 'Reporte_Anual_Ventas_' . $anio;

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
            .resumen { margin-bottom: 18px; width: 75%; }
            .resumen th { background: #c9a24b; color: #0b1f3a; }
        </style>
    </head>
    <body>
        <h1>Esencia Divina - Reporte anual de ventas <?php echo $anio; ?></h1>

        <table class="resumen">
            <tr><th>Indicador</th><th>Resultado</th></tr>
            <tr><td>Cantidad de ventas</td><td class="numero"><?php echo $cantidadVentas; ?></td></tr>
            <tr><td>Total vendido</td><td class="numero">S/ <?php echo number_format($totalAnual, 2, '.', ''); ?></td></tr>
            <tr><td>Promedio por venta</td><td class="numero">S/ <?php echo number_format($promedioVenta, 2, '.', ''); ?></td></tr>
            <tr><td>Venta de mayor monto</td><td class="numero">S/ <?php echo number_format($ventaMayor, 2, '.', ''); ?></td></tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>ID Venta</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Usuario</th>
                    <th>Total pagado (S/)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$ventas): ?>
                    <tr><td colspan="5">No se registraron ventas durante el año seleccionado.</td></tr>
                <?php else: ?>
                    <?php foreach ($ventas as $venta): ?>
                        <tr>
                            <td><?php echo (int) $venta['id_venta']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime((string) $venta['fecha_venta'])); ?></td>
                            <td><?php echo htmlspecialchars((string) $venta['nombre_cliente'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string) $venta['usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="numero"><?php echo number_format((float) $venta['total'], 2, '.', ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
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

$pdf = new ReporteVentasPDF('L', 'mm', 'A4');
$pdf->tituloReporte = 'Reporte anual de ventas';
$pdf->periodoReporte = 'Año ' . $anio;
$pdf->logoPath = dirname(__DIR__, 3) . '/public/images/logo-redondo_esenciadivina.png';
$pdf->SetMargins(20, 14, 20);
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();
$pdf->encabezadoTabla();

if (!$ventas) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->SetTextColor(90, 90, 90);
    $pdf->Cell(246, 12, textoPdf('No se registraron ventas durante el año seleccionado.'), 1, 1, 'C');
} else {
    $relleno = false;

    foreach ($ventas as $venta) {
        $pdf->filaVenta($venta, $relleno);
        $relleno = !$relleno;
    }
}

$pdf->resumen($cantidadVentas, $totalAnual);
$pdf->Ln(3);
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(123, 8, textoPdf('Promedio por venta: S/ ' . number_format($promedioVenta, 2, '.', ',')), 1, 0, 'L');
$pdf->Cell(123, 8, textoPdf('Venta de mayor monto: S/ ' . number_format($ventaMayor, 2, '.', ',')), 1, 1, 'R');

while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdf->Output('D', $nombreBase . '.pdf');
exit;
