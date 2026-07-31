<?php
ob_start();

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles(['ADMINISTRADOR']);

$tipo = strtolower(trim((string) ($_POST['tipo_exportacion'] ?? 'pdf')));
if ($tipo === 'xls') {
    $tipo = 'excel';
}

if (!in_array($tipo, ['pdf', 'excel'], true)) {
    http_response_code(400);
    exit('Formato de exportación no válido.');
}

$fechaInicio = trim((string) ($_POST['fecha_inicio'] ?? date('Y-m-01')));
$fechaFin = trim((string) ($_POST['fecha_fin'] ?? date('Y-m-d')));
$idCliente = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
$idUsuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

$inicioValido = DateTime::createFromFormat('Y-m-d', $fechaInicio);
$finValido = DateTime::createFromFormat('Y-m-d', $fechaFin);

if (
    !$inicioValido ||
    !$finValido ||
    $inicioValido->format('Y-m-d') !== $fechaInicio ||
    $finValido->format('Y-m-d') !== $fechaFin ||
    $fechaInicio > $fechaFin
) {
    http_response_code(422);
    exit('El rango de fechas no es válido.');
}

$condiciones = [
    'DATE(v.fecha_venta) BETWEEN :fecha_inicio AND :fecha_fin',
];
$parametros = [
    ':fecha_inicio' => $fechaInicio,
    ':fecha_fin' => $fechaFin,
];

if ($idCliente) {
    $condiciones[] = 'v.id_cliente = :id_cliente';
    $parametros[':id_cliente'] = $idCliente;
}

if ($idUsuario) {
    $condiciones[] = 'v.id_usuario = :id_usuario';
    $parametros[':id_usuario'] = $idUsuario;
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
    WHERE " . implode(' AND ', $condiciones) . "
    ORDER BY v.fecha_venta DESC, v.id_venta DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cantidad = count($ventas);
$total = array_sum(array_map(static fn(array $venta): float => (float) $venta['total'], $ventas));
$nombreBase = 'Reporte_Ventas_' . str_replace('-', '', $fechaInicio) . '_a_' . str_replace('-', '', $fechaFin);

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
        <style>
            body { font-family: Arial, sans-serif; }
            table { border-collapse: collapse; width: 100%; }
            th { background: #0b1f3a; color: #fff; }
            th, td { border: 1px solid #888; padding: 7px; }
            .numero { text-align: right; }
        </style>
    </head>
    <body>
        <h1>Esencia Divina - Reporte de ventas</h1>
        <p>Desde <?php echo $inicioValido->format('d/m/Y'); ?> hasta <?php echo $finValido->format('d/m/Y'); ?></p>
        <table>
            <thead>
                <tr><th>ID</th><th>Fecha</th><th>Cliente</th><th>Usuario</th><th>Total</th></tr>
            </thead>
            <tbody>
                <?php if (!$ventas): ?>
                    <tr><td colspan="5">No hay registros para los filtros seleccionados.</td></tr>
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
                <tr><td colspan="4"><strong>TOTAL GENERAL</strong></td><td class="numero"><strong><?php echo number_format($total, 2, '.', ''); ?></strong></td></tr>
            </tbody>
        </table>
        <p>Total de registros: <?php echo $cantidad; ?></p>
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
$pdf->tituloReporte = 'Reporte de ventas';
$pdf->periodoReporte = 'Desde ' . $inicioValido->format('d/m/Y') . ' hasta ' . $finValido->format('d/m/Y');
$pdf->logoPath = dirname(__DIR__, 3) . '/public/images/logo-redondo_esenciadivina.png';
$pdf->SetMargins(20, 14, 20);
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();
$pdf->encabezadoTabla();

if (!$ventas) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->SetTextColor(90, 90, 90);
    $pdf->Cell(246, 12, textoPdf('No hay registros para los filtros seleccionados.'), 1, 1, 'C');
} else {
    foreach ($ventas as $indice => $venta) {
        $pdf->filaVenta($venta, $indice % 2 === 0);
    }
}

$pdf->resumen($cantidad, $total);

while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdf->Output('D', $nombreBase . '.pdf');
exit;
