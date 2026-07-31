<?php
// Mostrar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Tipo de respuesta
header('Content-Type: application/json');

// Conexión a base de datos
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


try {
    // Leer JSON desde el cuerpo de la solicitud
    $json = file_get_contents("php://input");

    // Verificar si se recibió contenido
    if (!$json) {
        throw new Exception("No se recibió contenido JSON.");
    }

    // Decodificar el JSON a un array
    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Error al decodificar JSON: " . json_last_error_msg());
    }

    // Validaciones de datos requeridos
    if (!isset($data['id_cliente']) || !is_numeric($data['id_cliente'])) {
        throw new Exception("ID de cliente inválido.");
    }

    if (!isset($data['productos']) || !is_array($data['productos']) || count($data['productos']) === 0) {
        throw new Exception("La lista de productos es inválida o está vacía.");
    }

    $id_cliente = $data['id_cliente'];
    $productos = $data['productos'];
    $igv = $data['igv'] ?? 0;
    $total = $data['total'] ?? 0;

    // Insertar la venta
    $stmt = $pdo->prepare("INSERT INTO ventas (id_cliente, igv, total, estado, fecha) VALUES (?, ?, ?, 'activo', NOW())");
    $stmt->execute([$id_cliente, $igv, $total]);

    // Obtener ID generado
    $id_venta = $pdo->lastInsertId();

    // Insertar cada detalle de producto
    $stmt_det = $pdo->prepare("INSERT INTO detalleventas (id_venta, codigo_producto, precio, cantidad) VALUES (?, ?, ?, ?)");

    foreach ($productos as $item) {
        if (!isset($item['codigo'], $item['precio'], $item['cantidad'])) {
            throw new Exception("Faltan datos en uno de los productos.");
        }

        $stmt_det->execute([
            $id_venta,
            $item['codigo'],
            $item['precio'],
            $item['cantidad']
        ]);
    }

    // Éxito
    echo json_encode([
        "success" => true,
        "message" => "Venta registrada correctamente.",
        "id_venta" => $id_venta
    ]);

} catch (Exception $e) {
    // Error interno
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}
