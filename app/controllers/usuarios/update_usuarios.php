<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


// Obtener los datos enviados por POST
$id_usuario = $_POST['id_usuario'];
$nombres = $_POST['nombres'];
$email = $_POST['email'];  
$id_rol = $_POST['id_rol'];  

// Obtener fecha y hora actual
$fechaHora = date('Y-m-d H:i:s');  

// Preparar la consulta SQL para actualizar el usuario
$sql = "UPDATE usuarios SET 
            nombres = :nombres, 
            email = :email, 
            id_rol = :id_rol, 
            fyh_actualizacion = :fyh_actualizacion 
        WHERE id_usuario = :id_usuario";

$sql_update = $pdo->prepare($sql);
$sql_update->bindParam(':id_usuario', $id_usuario);
$sql_update->bindParam(':nombres', $nombres);
$sql_update->bindParam(':email', $email);
$sql_update->bindParam(':id_rol', $id_rol);
$sql_update->bindParam(':fyh_actualizacion', $fechaHora);

// Ejecutar la consulta
if ($sql_update->execute()) {
    echo " Usuario actualizado exitosamente.";
} else {
    echo " Ocurrió un error al actualizar el usuario.";
}
?>
