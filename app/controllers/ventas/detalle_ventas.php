<?php
include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


if (!isset($_POST['id_venta'])) {
    echo "<div class='alert alert-danger'>ID de venta no especificado</div>";
    exit;
}

$id_venta = $_POST['id_venta'];

// Obtener información de la venta
$sql_venta = "SELECT v.*, u.nombres, u.email 
              FROM ventas v 
              INNER JOIN usuarios u ON v.id_usuario = u.id_usuario 
              WHERE v.id_venta = :id_venta";
$stmt_venta = $pdo->prepare($sql_venta);
$stmt_venta->execute(['id_venta' => $id_venta]);
$venta = $stmt_venta->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    echo "<div class='alert alert-danger'>Venta no encontrada</div>";
    exit;
}

// Obtener detalles de los productos
$sql_detalle = "SELECT dv.*, p.nombre_producto, p.codigo_producto, p.stock as stock_actual
                FROM detalle_ventas dv 
                INNER JOIN productos p ON dv.id_producto = p.id_producto 
                WHERE dv.id_venta = :id_venta";
$stmt_detalle = $pdo->prepare($sql_detalle);
$stmt_detalle->execute(['id_venta' => $id_venta]);
$detalles = $stmt_detalle->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <!-- Información del Cliente -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <strong><i class="fas fa-user"></i> Información del Cliente</strong>
                </div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($venta['nombres']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($venta['email']); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <strong><i class="fas fa-file-invoice"></i> Información de la Venta</strong>
                </div>
                <div class="card-body">
                    <p><strong>Venta #:</strong> <?php echo $venta['id_venta']; ?></p>
                    <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i:s', strtotime($venta['fecha_venta'])); ?></p>
                    <p><strong>Estado:</strong> <span class="badge badge-success"><?php echo $venta['estado']; ?></span></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Productos Vendidos -->
    <h5 class="mb-3"><i class="fas fa-shopping-bag"></i> Productos Vendidos:</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th width="15%">Código</th>
                    <th>Producto</th>
                    <th width="10%">Cantidad</th>
                    <th width="15%">Precio Unit.</th>
                    <th width="15%">Subtotal</th>
                    <th width="15%">Stock Actual</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalles as $detalle): ?>
                <tr>
                    <td><code><?php echo htmlspecialchars($detalle['codigo_producto']); ?></code></td>
                    <td><?php echo htmlspecialchars($detalle['nombre_producto']); ?></td>
                    <td class="text-center"><span class="badge badge-primary"><?php echo $detalle['cantidad']; ?></span></td>
                    <td class="text-right">S/. <?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                    <td class="text-right"><strong>S/. <?php echo number_format($detalle['subtotal'], 2); ?></strong></td>
                    <td class="text-center">
                        <?php 
                        $stock = $detalle['stock_actual'];
                        $badge_class = $stock > 10 ? 'success' : ($stock > 5 ? 'warning' : 'danger');
                        ?>
                        <span class="badge badge-<?php echo $badge_class; ?>">
                            <?php echo $stock; ?> unidades
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-light">
                <tr>
                    <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
                    <td class="text-right">
                        <h5 class="text-success mb-0">
                            <strong>S/. <?php echo number_format($venta['total_venta'], 2); ?></strong>
                        </h5>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle"></i> <strong>Nota:</strong> El stock se actualizó automáticamente al procesar esta venta.
    </div>
</div>