<?php
include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


// Verificar que se reciban los datos necesarios
if (!isset($_POST['id_producto'])) {
    echo json_encode(['success' => false, 'message' => 'ID de producto no especificado']);
    exit;
}

$id_producto = $_POST['id_producto'];
$codigo_producto = $_POST['codigo_producto'];
$nombre_producto = $_POST['nombre_producto'];
$descripcion_producto = $_POST['descripcion_producto'];
$stock = $_POST['stock'];
$precio_venta = $_POST['precio_venta'];
$id_categoria = $_POST['id_categoria'];
$imagen_actual = $_POST['imagen_actual'];

// Fecha y hora de actualización
$fyh_actualizacion = date('Y-m-d H:i:s');

// Variable para la nueva imagen
$nombre_imagen_final = $imagen_actual; // Por defecto mantener la imagen actual

// Procesar nueva imagen si se subió una
if (isset($_FILES['imagen_producto']) && $_FILES['imagen_producto']['error'] == 0) {
    $imagen = $_FILES['imagen_producto'];
    $nombre_archivo = $imagen['name'];
    $tipo_archivo = $imagen['type'];
    $tamano_archivo = $imagen['size'];
    $tmp_archivo = $imagen['tmp_name'];
    
    // Validar tipo de archivo
    $extensiones_permitidas = array('jpg', 'jpeg', 'png', 'gif', 'webp');
    $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
    
    if (!in_array($extension, $extensiones_permitidas)) {
        echo json_encode(['success' => false, 'message' => 'Formato de imagen no válido. Use: jpg, jpeg, png, gif, webp']);
        exit;
    }
    
    // Validar tamaño (máximo 5MB)
    if ($tamano_archivo > 5242880) {
        echo json_encode(['success' => false, 'message' => 'La imagen es demasiado grande. Máximo 5MB']);
        exit;
    }
    
    // Generar nombre único para la imagen
    $nombre_imagen_final = 'producto_' . $id_producto . '_' . time() . '.' . $extension;
    $ruta_destino = '../../../public/images/productos/' . $nombre_imagen_final;
    
    // Crear directorio si no existe
    if (!file_exists('../../../public/images/productos/')) {
        mkdir('../../../public/images/productos/', 0777, true);
    }
    
    // Mover archivo
    if (move_uploaded_file($tmp_archivo, $ruta_destino)) {
        // Si hay una imagen anterior y es diferente de default.png, eliminarla
        if (!empty($imagen_actual) && $imagen_actual != 'default.png') {
            $ruta_imagen_anterior = '../../../public/images/productos/' . $imagen_actual;
            if (file_exists($ruta_imagen_anterior)) {
                unlink($ruta_imagen_anterior);
            }
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al subir la imagen']);
        exit;
    }
}

try {
    // Preparar la consulta SQL
    $sql = "UPDATE productos SET 
            codigo_producto = :codigo_producto,
            nombre_producto = :nombre_producto,
            descripcion_producto = :descripcion_producto,
            stock = :stock,
            precio_venta = :precio_venta,
            id_categoria = :id_categoria,
            imagen_producto = :imagen_producto,
            fyh_actualizacion = :fyh_actualizacion
            WHERE id_producto = :id_producto";
    
    $sentencia = $pdo->prepare($sql);
    
    // Vincular parámetros
    $sentencia->bindParam(':codigo_producto', $codigo_producto);
    $sentencia->bindParam(':nombre_producto', $nombre_producto);
    $sentencia->bindParam(':descripcion_producto', $descripcion_producto);
    $sentencia->bindParam(':stock', $stock);
    $sentencia->bindParam(':precio_venta', $precio_venta);
    $sentencia->bindParam(':id_categoria', $id_categoria);
    $sentencia->bindParam(':imagen_producto', $nombre_imagen_final);
    $sentencia->bindParam(':fyh_actualizacion', $fyh_actualizacion);
    $sentencia->bindParam(':id_producto', $id_producto);
    
    // Ejecutar la consulta
    if ($sentencia->execute()) {
        session_start();
        $_SESSION['mensaje'] = "Producto actualizado correctamente";
        $_SESSION['icono'] = "success";
        echo json_encode(['success' => true, 'message' => 'Producto actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el producto']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>