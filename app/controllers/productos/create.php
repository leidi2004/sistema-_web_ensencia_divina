<?php
include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


// Recibir datos del formulario
$codigo_producto = $_POST['codigo_producto'];
$nombre_producto = $_POST['nombre_producto'];
$descripcion_producto = $_POST['descripcion_producto'];
$stock = $_POST['stock'];
$precio_venta = $_POST['precio_venta'];
$id_categoria = $_POST['id_categoria'];

// Manejo de la imagen
$imagen_producto = null;
$directorio_imagenes = '../../../public/images/productos/';

// Crear directorio si no existe
if (!file_exists($directorio_imagenes)) {
    mkdir($directorio_imagenes, 0777, true);
}

// Procesar imagen si se subió
if (isset($_FILES['imagen_producto']) && $_FILES['imagen_producto']['error'] == 0) {
    $archivo = $_FILES['imagen_producto'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    
    // Validar extensión
    $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($extension, $extensiones_permitidas)) {
        // Generar nombre único para la imagen
        $nombre_archivo = uniqid('prod_') . '.' . $extension;
        $ruta_destino = $directorio_imagenes . $nombre_archivo;
        
        // Mover archivo
        if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
            $imagen_producto = $nombre_archivo;
        }
    }
}

// Insertar en base de datos
$sentencia = $pdo->prepare("INSERT INTO productos 
    (codigo_producto, nombre_producto, descripcion_producto, stock, precio_venta, id_categoria, imagen_producto, fyh_creacion) 
    VALUES (:codigo_producto, :nombre_producto, :descripcion_producto, :stock, :precio_venta, :id_categoria, :imagen_producto, NOW())");

$sentencia->bindParam(':codigo_producto', $codigo_producto);
$sentencia->bindParam(':nombre_producto', $nombre_producto);
$sentencia->bindParam(':descripcion_producto', $descripcion_producto);
$sentencia->bindParam(':stock', $stock);
$sentencia->bindParam(':precio_venta', $precio_venta);
$sentencia->bindParam(':id_categoria', $id_categoria);
$sentencia->bindParam(':imagen_producto', $imagen_producto);

if ($sentencia->execute()) {
    echo "success";
} else {
    echo "error";
}
?>