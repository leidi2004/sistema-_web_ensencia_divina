<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles(['ADMINISTRADOR'], true);

$anio = filter_input(INPUT_POST, 'anio', FILTER_VALIDATE_INT) ?: (int) date('Y');

$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
];

$resumen = [];
foreach ($meses as $numero => $nombre) {
    $resumen[$numero] = [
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
    if (isset($resumen[$numeroMes])) {
        $resumen[$numeroMes]['cantidad'] = (int) $fila['cantidad_ventas'];
        $resumen[$numeroMes]['total'] = (float) $fila['total_vendido'];
    }
}

$totalVentas = array_sum(array_column($resumen, 'cantidad'));
$totalAnual = array_sum(array_column($resumen, 'total'));
$promedioMensual = $totalAnual / 12;
?>

<div class="table-responsive">
    <table class="table table-bordered table-hover text-center">
        <thead class="thead-dark">
            <tr>
                <th>Mes</th>
                <th>Cantidad de ventas</th>
                <th>Total vendido</th>
                <th>Participación anual</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resumen as $fila): ?>
                <?php $porcentaje = $totalAnual > 0 ? ($fila['total'] / $totalAnual) * 100 : 0; ?>
                <tr>
                    <td><?php echo htmlspecialchars($fila['mes'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo $fila['cantidad']; ?></td>
                    <td>S/ <?php echo number_format($fila['total'], 2); ?></td>
                    <td><?php echo number_format($porcentaje, 2); ?>%</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="font-weight-bold">
                <td>Total / Promedio</td>
                <td><?php echo $totalVentas; ?> ventas</td>
                <td>S/ <?php echo number_format($totalAnual, 2); ?></td>
                <td>Promedio mensual: S/ <?php echo number_format($promedioMensual, 2); ?></td>
            </tr>
        </tfoot>
    </table>
</div>
