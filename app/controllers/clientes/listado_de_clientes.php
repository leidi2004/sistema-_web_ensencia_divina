<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);

$stmtClientes = $pdo->prepare('SELECT * FROM clientes ORDER BY id_cliente DESC');
$stmtClientes->execute();
$clientes_datos = $stmtClientes->fetchAll(PDO::FETCH_ASSOC) ?: [];
