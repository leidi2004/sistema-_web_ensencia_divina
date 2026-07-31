<?php
session_start();
include('../../config.php');

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $URL . '/app/controllers/registrarse/registrar.php');
    exit;
}

// Obtener y limpiar datos del formulario
$nombres = trim($_POST['nombres']);
$email = trim($_POST['email']);
$password = $_POST['password_user'];
$password_confirm = $_POST['password_confirm'];
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : null;

// Validaciones básicas
if (empty($nombres) || empty($email) || empty($password)) {
    $_SESSION['error_registro'] = "Todos los campos obligatorios deben estar completos";
    header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
    exit;
}

// Validar formato de email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_registro'] = "El correo electrónico no es válido";
    header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
    exit;
}

// Validar que las contraseñas coincidan
if ($password !== $password_confirm) {
    $_SESSION['error_registro'] = "Las contraseñas no coinciden";
    header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
    exit;
}

// Validar longitud de contraseña
if (strlen($password) < 6) {
    $_SESSION['error_registro'] = "La contraseña debe tener al menos 6 caracteres";
    header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
    exit;
}

try {
    // Verificar si el email ya existe
    $sql_check = "SELECT id_usuario FROM usuarios WHERE email = :email";
    $query_check = $pdo->prepare($sql_check);
    $query_check->bindParam(':email', $email);
    $query_check->execute();
    
    if ($query_check->rowCount() > 0) {
        $_SESSION['error_registro'] = "Este correo electrónico ya está registrado";
        header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
        exit;
    }
    
    // Encriptar contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Obtener el ID del rol CLIENTE (asumiendo que existe)
    $sql_rol = "SELECT id_rol FROM roles WHERE rol = 'CLIENTE' LIMIT 1";
    $query_rol = $pdo->prepare($sql_rol);
    $query_rol->execute();
    $rol = $query_rol->fetch(PDO::FETCH_ASSOC);
    
    if (!$rol) {
        // Si no existe el rol CLIENTE, usar un valor por defecto o crearlo
        $id_rol = 2; // Ajusta este valor según tu base de datos
    } else {
        $id_rol = $rol['id_rol'];
    }
    
    // Insertar nuevo usuario
    $sql_insert = "INSERT INTO usuarios (nombres, email, password_user, id_rol, fyh_creacion) 
                   VALUES (:nombres, :email, :password, :id_rol, NOW())";
    
    $query_insert = $pdo->prepare($sql_insert);
    $query_insert->bindParam(':nombres', $nombres);
    $query_insert->bindParam(':email', $email);
    $query_insert->bindParam(':password', $password_hash);
    $query_insert->bindParam(':id_rol', $id_rol);
    
    if ($query_insert->execute()) {
        // Obtener el ID del usuario recién creado
        $id_usuario_nuevo = $pdo->lastInsertId();
        
        // Obtener los datos completos del usuario para la sesión
        $sql_usuario = "SELECT u.*, r.rol FROM usuarios u 
                       INNER JOIN roles r ON u.id_rol = r.id_rol 
                       WHERE u.id_usuario = :id_usuario";
        $query_usuario = $pdo->prepare($sql_usuario);
        $query_usuario->bindParam(':id_usuario', $id_usuario_nuevo);
        $query_usuario->execute();
        $usuario_nuevo = $query_usuario->fetch(PDO::FETCH_ASSOC);
        
        // Iniciar sesión automáticamente
        $_SESSION['sesion_id'] = $usuario_nuevo['id_usuario'];
        $_SESSION['sesion_email'] = $usuario_nuevo['email'];
        $_SESSION['sesion_nombres'] = $usuario_nuevo['nombres'];
        $_SESSION['sesion_rol'] = $usuario_nuevo['rol'];
        
        // Redirigir al index con mensaje de bienvenida
        header('Location: ' . $URL . './indexx.php');
        exit;
    } else {
        $_SESSION['error_registro'] = "Error al crear la cuenta. Inténtalo de nuevo";
        header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
        exit;
    }
    
} catch (PDOException $e) {
    $_SESSION['error_registro'] = "Error en el sistema. Contacta al administrador";
    // Para desarrollo, puedes descomentar la siguiente línea:
    // $_SESSION['error_registro'] = "Error: " . $e->getMessage();
    header('Location: ' . $URL . '../app/controllers/registrarse/registrar.php');
    exit;
}
?>