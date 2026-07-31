<?php
// app/controllers/ventas/consulta_ventas.php
include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


if (isset($_GET['action'])) {
    $action = $_GET['action'];

    switch ($action) {
        case 'listar_ventas':
            listarVentas();
            break;
        
        case 'detalle_venta':
            if (isset($_GET['venta_id'])) {
                obtenerDetalleVenta($_GET['venta_id']);
            }
            break;
            
        case 'ventas_por_fecha':
            if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])) {
                obtenerVentasPorFecha($_GET['fecha_inicio'], $_GET['fecha_fin']);
            }
            break;
    }
}

function listarVentas() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                v.id,
                v.fecha_venta,
                COALESCE(c.nombres, 'Cliente Genérico') as cliente,
                v.subtotal,
                v.igv,
                v.total,
                v.estado,
                u.nombres as vendedor
            FROM ventas v
            LEFT JOIN clientes c ON v.cliente_id = c.id
            LEFT JOIN usuarios u ON v.usuario_id = u.id
            WHERE v.estado = 'activo'
            ORDER BY v.fecha_venta DESC
        ");
        
        $stmt->execute();
        $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $ventas
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al consultar ventas: ' . $e->getMessage()
        ]);
    }
}

function obtenerDetalleVenta($venta_id) {
    global $pdo;
    
    try {
        // Obtener información de la venta
        $stmt_venta = $pdo->prepare("
            SELECT 
                v.*,
                COALESCE(c.nombres, 'Cliente Genérico') as cliente,
                u.nombres as vendedor
            FROM ventas v
            LEFT JOIN clientes c ON v.cliente_id = c.id
            LEFT JOIN usuarios u ON v.usuario_id = u.id
            WHERE v.id = ?
        ");
        
        $stmt_venta->execute([$venta_id]);
        $venta = $stmt_venta->fetch(PDO::FETCH_ASSOC);
        
        if (!$venta) {
            throw new Exception('Venta no encontrada');
        }
        
        // Obtener detalles de la venta
        $stmt_detalle = $pdo->prepare("
            SELECT 
                dv.*,
                p.nombres as producto_nombre,
                p.codigo as producto_codigo
            FROM detalleventas dv
            INNER JOIN productos p ON dv.producto_id = p.id
            WHERE dv.venta_id = ?
        ");
        
        $stmt_detalle->execute([$venta_id]);
        $detalles = $stmt_detalle->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'venta' => $venta,
            'detalles' => $detalles
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener detalle de venta: ' . $e->getMessage()
        ]);
    }
}

function obtenerVentasPorFecha($fecha_inicio, $fecha_fin) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                v.id,
                v.fecha_venta,
                COALESCE(c.nombres, 'Cliente Genérico') as cliente,
                v.subtotal,
                v.igv,
                v.total,
                v.estado,
                u.nombres as vendedor
            FROM ventas v
            LEFT JOIN clientes c ON v.cliente_id = c.id
            LEFT JOIN usuarios u ON v.usuario_id = u.id
            WHERE v.estado = 'activo' 
            AND DATE(v.fecha_venta) BETWEEN ? AND ?
            ORDER BY v.fecha_venta DESC
        ");
        
        $stmt->execute([$fecha_inicio, $fecha_fin]);
        $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calcular totales
        $total_ventas = count($ventas);
        $total_importe = array_sum(array_column($ventas, 'total'));
        
        echo json_encode([
            'success' => true,
            'data' => $ventas,
            'resumen' => [
                'total_ventas' => $total_ventas,
                'total_importe' => $total_importe
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al consultar ventas por fecha: ' . $e->getMessage()
        ]);
    }
}
?>