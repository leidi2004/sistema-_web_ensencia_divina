<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);

$stmtRoles = $pdo->prepare('SELECT * FROM roles ORDER BY id_rol ASC');
$stmtRoles->execute();
$roles = $stmtRoles->fetchAll(PDO::FETCH_ASSOC) ?: [];
