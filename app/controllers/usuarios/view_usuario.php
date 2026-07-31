<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);



// Verificar que se haya enviado el ID
if (isset($_POST['id_usuario']) && !empty($_POST['id_usuario'])) {
    $id_usuario = $_POST['id_usuario'];

    // Consulta segura con PDO
    $sql = "SELECT * FROM usuarios WHERE id_usuario = :id_usuario";
    $sql_view = $pdo->prepare($sql);
    $sql_view->bindParam(':id_usuario', $id_usuario);
    $sql_view->execute();

    $usuario = $sql_view->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        echo "<strong>ID:</strong> " . ($usuario['id_usuario']) . "<br>";
        echo "<strong>Nombre:</strong> " . ($usuario['nombres']) . "<br>";
        echo "<strong>Email:</strong> " . ($usuario['email']) . "<br>";
        echo "<strong>ID Rol:</strong> " . ($usuario['id_rol']) . "<br>";
    } else {
        echo "Usuario no encontrado.";
    }
} else {
    echo "ID de usuario no recibido.";
}
?>
