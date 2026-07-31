<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);

if (($_GET['action'] ?? '') !== 'buscar_productos') {
    exit;
}

$busqueda = trim((string) ($_GET['nombre_producto'] ?? ''));
if ($busqueda === '') {
    exit;
}

$stmt = $pdo->prepare("SELECT id_producto, codigo_producto, nombre_producto, precio_venta, stock
    FROM productos
    WHERE (nombre_producto LIKE :nombre OR codigo_producto LIKE :codigo)
      AND stock > 0
    ORDER BY nombre_producto
    LIMIT 15");
$stmt->execute([
    ':nombre' => '%' . $busqueda . '%',
    ':codigo' => '%' . $busqueda . '%'
]);

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $producto) {
    echo '<a href="#" class="dropdown-item agregar-producto"'
        . ' data-id="' . (int) $producto['id_producto'] . '"'
        . ' data-codigo="' . htmlspecialchars($producto['codigo_producto'], ENT_QUOTES, 'UTF-8') . '"'
        . ' data-nombres="' . htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8') . '"'
        . ' data-precio="' . htmlspecialchars($producto['precio_venta'], ENT_QUOTES, 'UTF-8') . '"'
        . ' data-stock="' . (int) $producto['stock'] . '">'
        . htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8')
        . ' - S/ ' . number_format((float) $producto['precio_venta'], 2)
        . ' (Stock: ' . (int) $producto['stock'] . ')</a>';
}
