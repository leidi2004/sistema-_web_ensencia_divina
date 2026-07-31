<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


// Validar que se recibe por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="alert alert-danger">Acceso no permitido.</div>';
    exit;
}

$nombre = trim($_POST['nombre_cliente'] ?? '');
$dni_ruc = trim($_POST['dni_ruc_cliente'] ?? '');
$celular = trim($_POST['celular_cliente'] ?? '');
$email = trim($_POST['email_cliente'] ?? '');
$fechaHora = date('Y-m-d H:i:s');

if ($nombre && $dni_ruc && $celular && $email) {
    try {
        $sql = "INSERT INTO clientes (nombre_cliente, dni_ruc_cliente, celular_cliente, email_cliente, fyh_creacion)
                VALUES (:nombre, :dni_ruc, :celular, :email, :fyh_creacion)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':dni_ruc' => $dni_ruc,
            ':celular' => $celular,
            ':email' => $email,
            ':fyh_creacion' => $fechaHora
        ]);
        echo '<div class="alert alert-success">Cliente registrado correctamente.</div>';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error al registrar: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
} else {
    echo '<div class="alert alert-warning">Todos los campos son obligatorios.</div>';
}
?>
