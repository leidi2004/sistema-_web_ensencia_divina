<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['rol']) || empty(trim($_POST['rol']))) {
        echo "<div class='alert alert-danger'>El nombre del rol es obligatorio</div>";
        exit;
    }

    $rol = trim($_POST['rol']);

    try {
        $stmt = $pdo->prepare("INSERT INTO roles (rol, fyh_creacion, fyh_actualizacion) VALUES (:rol, NOW(), NOW())");
        $stmt->bindParam(':rol', $rol);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Rol creado correctamente</div>";
        } else {
            echo "<div class='alert alert-danger'>Error al crear el rol</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
