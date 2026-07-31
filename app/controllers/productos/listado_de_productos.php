<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);

$stmtProductos = $pdo->prepare('SELECT * FROM productos ORDER BY id_producto DESC');
$stmtProductos->execute();
$productos_datos = $stmtProductos->fetchAll(PDO::FETCH_ASSOC) ?: [];
