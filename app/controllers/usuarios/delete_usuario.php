<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


// Verificar que se recibió el ID del usuario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_usuario'])) {
    
    // Validar y sanitizar el ID del usuario
    $id_usuario = filter_var($_POST['id_usuario'], FILTER_VALIDATE_INT);

    if ($id_usuario === false) {
        echo "ID de usuario inválido.";
        exit;
    }

    try {
        // Preparar la consulta segura
        $sql = "DELETE FROM usuarios WHERE id_usuario = :id_usuario";
        $sql_delete = $pdo->prepare($sql);
        $sql_delete->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);

        // Ejecutar y verificar
        if ($sql_delete->execute()) {
            echo "Usuario eliminado exitosamente.";
        } else {
            echo "Ocurrió un error al eliminar el usuario.";
        }
    } catch (PDOException $e) {
        echo "Error en la base de datos: " . $e->getMessage();
    }

} else {
    echo "Solicitud no válida.";
}
?>
