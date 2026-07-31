<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);

$stmtUsuarios = $pdo->prepare('SELECT * FROM usuarios ORDER BY id_usuario DESC');
$stmtUsuarios->execute();
$usuarios_datos = $stmtUsuarios->fetchAll(PDO::FETCH_ASSOC) ?: [];
