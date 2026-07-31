<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);

$stmtCategorias = $pdo->prepare('SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC');
$stmtCategorias->execute();
$categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC) ?: [];
