<?php
ob_start();

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR']);

if (!defined('FPDF_FONTPATH')) {
    define('FPDF_FONTPATH', dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'font' . DIRECTORY_SEPARATOR);
}

require_once dirname(__DIR__, 3) . '/fpdf.php';
require_once __DIR__ . '/reporte_pdf_util.php';

$sql = "
    SELECT
        v.id_venta,
        v.fecha_venta,
        c.nombre_cliente,
        u.nombres AS usuario,
        v.total
    FROM ventas AS v
    INNER JOIN clientes AS c ON v.id_cliente = c.id_cliente
    INNER JOIN usuarios AS u ON v.id_usuario = u.id_usuario
    ORDER BY v.fecha_venta DESC, v.id_venta DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$ventas = $stmt->fetchAll();

$pdf = new ReporteVentasPDF('L', 'mm', 'A4');
$pdf->tituloReporte = 'REPORTE GENERAL DE VENTAS';
$pdf->periodoReporte = 'Incluye todas las ventas registradas en el sistema';
$pdf->logoPath = __DIR__ . '/../../../public/images/logo-redondo_esenciadivina.png';
$pdf->SetTitle(textoPdf('Reporte general de ventas'));
$pdf->SetAuthor(textoPdf('Esencia Divina'));
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 16);
$pdf->AddPage();
$pdf->encabezadoTabla();

$totalGeneral = 0.0;

if (empty($ventas)) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->SetTextColor(90, 90, 90);
    $pdf->Cell(246, 12, textoPdf('No existen ventas registradas.'), 1, 1, 'C');
} else {
    foreach ($ventas as $indice => $venta) {
        $pdf->filaVenta($venta, $indice % 2 === 0);
        $totalGeneral += (float) $venta['total'];
    }
}

$pdf->resumen(count($ventas), $totalGeneral);

while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdf->Output('D', 'Reporte_General_Ventas_' . date('Ymd_His') . '.pdf');
exit;
