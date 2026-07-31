<?php
include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


$id_producto = $_POST['id_producto'];
$imagen_producto = $_POST['imagen_producto'];

$directorio_imagenes = '../../../public/images/productos/';

// Eliminar imagen física si existe
if ($imagen_producto && file_exists($directorio_imagenes . $imagen_producto)) {
    unlink($directorio_imagenes . $imagen_producto);
}

// Eliminar de base de datos
$sentencia = $pdo->prepare("DELETE FROM productos WHERE id_producto = :id_producto");
$sentencia->bindParam(':id_producto', $id_producto);

if ($sentencia->execute()) {
    echo "success";
} else {
    echo "error";
}
?>