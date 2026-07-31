<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="alert alert-danger">Acceso no permitido.</div>';
    exit;
}

$id = trim($_POST['id_cliente'] ?? '');
$nombre = trim($_POST['nombre_cliente'] ?? '');
$dni_ruc = trim($_POST['dni_ruc_cliente'] ?? '');
$celular = trim($_POST['celular_cliente'] ?? '');
$email = trim($_POST['email_cliente'] ?? '');
$fechaHora = date('Y-m-d H:i:s');

if ($id && $nombre && $dni_ruc && $celular && $email) {
    try {
        $sql = "UPDATE clientes 
                SET nombre_cliente = :nombre,
                    dni_ruc_cliente = :dni_ruc,
                    celular_cliente = :celular,
                    email_cliente = :email,
                    fyh_actualizacion = :fyh_actualizacion
                WHERE id_cliente = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':dni_ruc' => $dni_ruc,
            ':celular' => $celular,
            ':email' => $email,
            ':fyh_actualizacion' => $fechaHora,
            ':id' => $id
        ]);
        echo '<div class="alert alert-success">Cliente actualizado correctamente.</div>';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error al actualizar: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
} else {
    echo '<div class="alert alert-warning">Todos los campos son obligatorios.</div>';
}
?>
