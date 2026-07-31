<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_rol']) || empty($_POST['id_rol'])) {
        echo "<div class='alert alert-danger'>ID de rol requerido</div>";
        exit;
    }

    $id_rol = (int) $_POST['id_rol'];

    try {
        $stmt = $pdo->prepare("DELETE FROM roles WHERE id_rol = :id_rol");
        $stmt->bindParam(':id_rol', $id_rol);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Rol eliminado correctamente</div>";
        } else {
            echo "<div class='alert alert-danger'>No se pudo eliminar el rol</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
