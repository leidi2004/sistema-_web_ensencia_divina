<?php
session_start();
include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


header('Content-Type: application/json; charset=utf-8');

try {
    // Validar sesión de usuario
    if (!isset($_SESSION['sesion_email'])) {
        throw new Exception('Sesión no válida. Por favor inicie sesión nuevamente.');
    }

    // Obtener ID del usuario desde la sesión
    $email_sesion = $_SESSION['sesion_email'];
    $sql_usuario = "SELECT id_usuario FROM usuarios WHERE email = :email LIMIT 1";
    $stmt_usuario = $pdo->prepare($sql_usuario);
    $stmt_usuario->bindParam(':email', $email_sesion);
    $stmt_usuario->execute();
    $usuario = $stmt_usuario->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        throw new Exception('Usuario no encontrado en el sistema');
    }

    $id_usuario = $usuario['id_usuario'];

    // Validar que se recibieron datos
    if (!isset($_POST['cliente']) || !isset($_POST['productos'])) {
        throw new Exception('Faltan datos requeridos (cliente o productos)');
    }

    $id_cliente = $_POST['cliente'];
    $productos = json_decode($_POST['productos'], true);

    // Validar cliente
    if (empty($id_cliente)) {
        throw new Exception('Debe seleccionar un cliente');
    }

    // Validar productos
    if (empty($productos) || !is_array($productos)) {
        throw new Exception('Debe agregar al menos un producto');
    }

    // Iniciar transacción
    $pdo->beginTransaction();

    // 1. Obtener datos completos de los productos y calcular totales
    $subtotal = 0;
    $productos_completos = [];

    $sql_producto = "SELECT id_producto, codigo_producto, nombre_producto, precio_venta, stock 
                     FROM productos 
                     WHERE codigo_producto = :codigo";
    $stmt_producto = $pdo->prepare($sql_producto);

    foreach ($productos as $prod) {
        $stmt_producto->bindParam(':codigo', $prod['codigo']);
        $stmt_producto->execute();
        $producto = $stmt_producto->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            throw new Exception("Producto con código '{$prod['codigo']}' no encontrado");
        }

        // Validar stock
        $cantidad = floatval($prod['cantidad']);
        if ($producto['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para '{$producto['nombre_producto']}' (Código: {$producto['codigo_producto']}). Disponible: {$producto['stock']}, Solicitado: {$cantidad}");
        }

        $precio = floatval($producto['precio_venta']);
        $subtotal_producto = $precio * $cantidad;
        $subtotal += $subtotal_producto;

        $productos_completos[] = [
            'id_producto' => $producto['id_producto'],
            'codigo' => $producto['codigo_producto'],
            'nombre' => $producto['nombre_producto'],
            'cantidad' => $cantidad,
            'precio' => $precio,
            'subtotal' => $subtotal_producto
        ];
    }

    // Calcular IGV y Total
    $igv = $subtotal * 0.18;
    $total = $subtotal + $igv;

    // 2. Insertar venta en tabla ventas
    $sql_venta = "INSERT INTO ventas (
                    id_cliente, 
                    id_usuario, 
                    subtotal, 
                    igv, 
                    total, 
                    fecha_venta, 
                    fyh_creacion
                  ) VALUES (
                    :id_cliente, 
                    :id_usuario, 
                    :subtotal, 
                    :igv, 
                    :total, 
                    NOW(), 
                    NOW()
                  )";
    
    $stmt_venta = $pdo->prepare($sql_venta);
    $stmt_venta->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
    $stmt_venta->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt_venta->bindParam(':subtotal', $subtotal);
    $stmt_venta->bindParam(':igv', $igv);
    $stmt_venta->bindParam(':total', $total);
    $stmt_venta->execute();

    // Obtener ID de la venta insertada
    $id_venta = $pdo->lastInsertId();

    if (!$id_venta) {
        throw new Exception('Error al registrar la venta');
    }

    // 3. Insertar detalles de venta y actualizar stock
    $sql_detalle = "INSERT INTO detalle_ventas (
                        id_venta, 
                        id_producto, 
                        cantidad, 
                        precio_unitario, 
                        subtotal, 
                        fyh_creacion
                    ) VALUES (
                        :id_venta, 
                        :id_producto, 
                        :cantidad, 
                        :precio, 
                        :subtotal, 
                        NOW()
                    )";
    
    $sql_update_stock = "UPDATE productos 
                         SET stock = stock - :cantidad,
                             fyh_actualizacion = NOW()
                         WHERE id_producto = :id_producto";

    $stmt_detalle = $pdo->prepare($sql_detalle);
    $stmt_update = $pdo->prepare($sql_update_stock);

    foreach ($productos_completos as $prod) {
        // Insertar detalle
        $stmt_detalle->bindParam(':id_venta', $id_venta, PDO::PARAM_INT);
        $stmt_detalle->bindParam(':id_producto', $prod['id_producto'], PDO::PARAM_INT);
        $stmt_detalle->bindParam(':cantidad', $prod['cantidad']);
        $stmt_detalle->bindParam(':precio', $prod['precio']);
        $stmt_detalle->bindParam(':subtotal', $prod['subtotal']);
        $stmt_detalle->execute();

        // Actualizar stock (REDUCIR)
        $stmt_update->bindParam(':cantidad', $prod['cantidad']);
        $stmt_update->bindParam(':id_producto', $prod['id_producto'], PDO::PARAM_INT);
        $stmt_update->execute();

        // Verificar que se actualizó
        if ($stmt_update->rowCount() == 0) {
            throw new Exception("Error al actualizar stock del producto '{$prod['nombre']}'");
        }
    }

    // 4. Confirmar transacción
    $pdo->commit();

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'mensaje' => '¡Venta registrada exitosamente! El stock ha sido actualizado.',
        'data' => [
            'id_venta' => $id_venta,
            'total' => number_format($total, 2),
            'subtotal' => number_format($subtotal, 2),
            'igv' => number_format($igv, 2),
            'productos_vendidos' => count($productos_completos),
            'fecha_venta' => date('Y-m-d H:i:s')
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Revertir transacción en caso de error
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Log del error (opcional)
    error_log("Error en create.php: " . $e->getMessage());
    
    // Respuesta de error
    echo json_encode([
        'success' => false,
        'mensaje' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>