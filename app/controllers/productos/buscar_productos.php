<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);
header('Content-Type: application/json; charset=utf-8');

if (($_POST['action'] ?? '') !== 'buscar_productos') {
    echo json_encode([]);
    exit;
}

$termino = trim((string) ($_POST['nombre_producto'] ?? ''));
$stmt = $pdo->prepare("SELECT id_producto, codigo_producto, nombre_producto, precio_venta, stock
    FROM productos
    WHERE (nombre_producto LIKE :nombre OR codigo_producto LIKE :codigo)
      AND stock > 0
    ORDER BY nombre_producto
    LIMIT 15");
$stmt->execute([':nombre' => '%' . $termino . '%', ':codigo' => '%' . $termino . '%']);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
