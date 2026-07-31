<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_rol']) || !isset($_POST['rol']) || empty(trim($_POST['rol']))) {
        echo "<div class='alert alert-danger'>Todos los campos son obligatorios</div>";
        exit;
    }

    $id_rol = (int) $_POST['id_rol'];
    $rol = trim($_POST['rol']);

    try {
        $stmt = $pdo->prepare("UPDATE roles SET rol = :rol, fyh_actualizacion = NOW() WHERE id_rol = :id_rol");
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':id_rol', $id_rol);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Rol actualizado correctamente</div>";
        } else {
            echo "<div class='alert alert-danger'>Error al actualizar el rol</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
