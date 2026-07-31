<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['CLIENTE'], true);

header('Content-Type: application/json; charset=utf-8');

try {
    if (empty($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
        throw new RuntimeException('El carrito está vacío.');
    }

    $idUsuario = (int) $_SESSION['sesion_id'];
    $stmtCliente = $pdo->prepare('SELECT id_cliente FROM clientes WHERE id_usuario = :id_usuario LIMIT 1');
    $stmtCliente->execute([':id_usuario' => $idUsuario]);
    $cliente = $stmtCliente->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
        throw new RuntimeException('No se encontró un perfil de cliente asociado a esta cuenta.');
    }
    $idCliente = (int) $cliente['id_cliente'];

    $pdo->beginTransaction();
    $subtotal = 0.0;
    $productosValidados = [];

    $stmtProducto = $pdo->prepare('SELECT id_producto, codigo_producto, nombre_producto, precio_venta, stock FROM productos WHERE id_producto = :id_producto FOR UPDATE');
    foreach ($_SESSION['carrito'] as $item) {
        $idProducto = (int) ($item['id'] ?? 0);
        $cantidad = (int) ($item['cantidad'] ?? 0);
        if ($idProducto <= 0 || $cantidad <= 0) {
            throw new RuntimeException('Se encontró un producto inválido en el carrito.');
        }

        $stmtProducto->execute([':id_producto' => $idProducto]);
        $producto = $stmtProducto->fetch(PDO::FETCH_ASSOC);
        if (!$producto) {
            throw new RuntimeException('Uno de los productos ya no existe.');
        }
        if ((int) $producto['stock'] < $cantidad) {
            throw new RuntimeException("Stock insuficiente para '{$producto['nombre_producto']}'. Disponible: {$producto['stock']}.");
        }

        $precio = (float) $producto['precio_venta'];
        $subtotalProducto = $precio * $cantidad;
        $subtotal += $subtotalProducto;
        $productosValidados[] = [
            'id_producto' => (int) $producto['id_producto'],
            'cantidad' => $cantidad,
            'precio' => $precio,
            'subtotal' => $subtotalProducto,
            'nombre' => $producto['nombre_producto']
        ];
    }

    $igv = $subtotal * 0.18;
    $total = $subtotal + $igv;

    $stmtVenta = $pdo->prepare("INSERT INTO ventas (id_cliente,id_usuario,subtotal,igv,total,fecha_venta,fyh_creacion)
        VALUES (:id_cliente,:id_usuario,:subtotal,:igv,:total,NOW(),NOW())");
    $stmtVenta->execute([
        ':id_cliente' => $idCliente,
        ':id_usuario' => $idUsuario,
        ':subtotal' => $subtotal,
        ':igv' => $igv,
        ':total' => $total
    ]);
    $idVenta = (int) $pdo->lastInsertId();

    $stmtDetalle = $pdo->prepare("INSERT INTO detalle_ventas (id_venta,id_producto,cantidad,precio_unitario,subtotal,fyh_creacion)
        VALUES (:id_venta,:id_producto,:cantidad,:precio,:subtotal,NOW())");
    $stmtStock = $pdo->prepare('UPDATE productos SET stock = stock - :cantidad, fyh_actualizacion = NOW() WHERE id_producto = :id_producto AND stock >= :cantidad');

    foreach ($productosValidados as $producto) {
        $stmtDetalle->execute([
            ':id_venta' => $idVenta,
            ':id_producto' => $producto['id_producto'],
            ':cantidad' => $producto['cantidad'],
            ':precio' => $producto['precio'],
            ':subtotal' => $producto['subtotal']
        ]);
        $stmtStock->execute([
            ':cantidad' => $producto['cantidad'],
            ':id_producto' => $producto['id_producto']
        ]);
        if ($stmtStock->rowCount() !== 1) {
            throw new RuntimeException("No se pudo actualizar el stock de '{$producto['nombre']}'.");
        }
    }

    $pdo->commit();
    $_SESSION['carrito'] = [];

    echo json_encode([
        'success' => true,
        'message' => '¡Compra realizada exitosamente!',
        'id_venta' => $idVenta,
        'total' => number_format($total, 2),
        'subtotal' => number_format($subtotal, 2),
        'igv' => number_format($igv, 2)
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
