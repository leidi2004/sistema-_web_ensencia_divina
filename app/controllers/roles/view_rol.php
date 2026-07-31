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
        $stmt = $pdo->prepare("SELECT * FROM roles WHERE id_rol = :id_rol");
        $stmt->bindParam(':id_rol', $id_rol);
        $stmt->execute();

        $rol = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($rol) {
            echo "<div class='card'><div class='card-body'>";
            echo "<p><strong>ID:</strong> {$rol['id_rol']}</p>";
            echo "<p><strong>Rol:</strong> {$rol['rol']}</p>";
            echo "<p><strong>Creado:</strong> {$rol['fyh_creacion']}</p>";
            echo "<p><strong>Actualizado:</strong> {$rol['fyh_actualizacion']}</p>";
            echo "</div></div>";
        } else {
            echo "<div class='alert alert-warning'>Rol no encontrado</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
