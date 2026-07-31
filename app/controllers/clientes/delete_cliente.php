<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="alert alert-danger">Acceso no permitido.</div>';
    exit;
}

$id = trim($_POST['id_cliente'] ?? '');

if ($id) {
    try {
        $sql = "DELETE FROM clientes WHERE id_cliente = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        echo '<div class="alert alert-success">Cliente eliminado correctamente.</div>';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error al eliminar: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
} else {
    echo '<div class="alert alert-warning">ID de cliente no válido.</div>';
}
?>
