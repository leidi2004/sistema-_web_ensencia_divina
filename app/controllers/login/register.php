<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config.php';

$formularioRegistro = $URL . '/app/controllers/registrarse/registrar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $formularioRegistro);
    exit;
}

$nombres = trim((string) ($_POST['nombres'] ?? ''));
$apellidos = trim((string) ($_POST['apellidos'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$telefono = trim((string) ($_POST['telefono'] ?? ''));
$direccion = trim((string) ($_POST['direccion'] ?? ''));
$password = (string) ($_POST['password_user'] ?? '');
$passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

if ($nombres === '' || $apellidos === '' || $email === '' || $password === '') {
    $_SESSION['error_registro'] = 'Completa todos los campos obligatorios.';
    header('Location: ' . $formularioRegistro);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_registro'] = 'Ingresa un correo electrónico válido.';
    header('Location: ' . $formularioRegistro);
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['error_registro'] = 'La contraseña debe tener al menos 6 caracteres.';
    header('Location: ' . $formularioRegistro);
    exit;
}

if ($password !== $passwordConfirm) {
    $_SESSION['error_registro'] = 'Las contraseñas no coinciden.';
    header('Location: ' . $formularioRegistro);
    exit;
}

try {
    $stmtRol = $pdo->prepare("SELECT id_rol FROM roles WHERE UPPER(TRIM(rol)) = 'CLIENTE' LIMIT 1");
    $stmtRol->execute();
    $rolCliente = $stmtRol->fetch(PDO::FETCH_ASSOC);

    if (!$rolCliente) {
        throw new RuntimeException('No existe el rol CLIENTE en la tabla roles.');
    }

    $idRolCliente = (int) $rolCliente['id_rol'];

    $stmtCorreo = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE email = :email LIMIT 1');
    $stmtCorreo->execute([':email' => $email]);

    if ($stmtCorreo->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['error_registro'] = 'El correo electrónico ya está registrado.';
        header('Location: ' . $formularioRegistro);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->beginTransaction();

    $sqlUsuario = "INSERT INTO usuarios (
            nombres, apellidos, email, telefono, direccion,
            password_user, id_rol, estado, token_recuperacion,
            fyh_creacion, fyh_actualizacion
        ) VALUES (
            :nombres, :apellidos, :email, :telefono, :direccion,
            :password_user, :id_rol, 1, '', NOW(), NOW()
        )";

    $stmtUsuario = $pdo->prepare($sqlUsuario);
    $stmtUsuario->execute([
        ':nombres' => $nombres,
        ':apellidos' => $apellidos,
        ':email' => $email,
        ':telefono' => $telefono,
        ':direccion' => $direccion,
        ':password_user' => $passwordHash,
        ':id_rol' => $idRolCliente
    ]);

    $idUsuario = (int) $pdo->lastInsertId();

    $sqlCliente = "INSERT INTO clientes (
            nombre_cliente, dni_ruc_cliente, id_tipo_documento,
            celular_cliente, email_cliente, direccion, id_sexo,
            fecha_nacimiento, id_usuario, fyh_creacion,
            fyh_actualizacion, estado
        ) VALUES (
            :nombre_cliente, '', NULL, :celular_cliente,
            :email_cliente, :direccion, NULL, NULL,
            :id_usuario, NOW(), NOW(), 1
        )";

    $stmtCliente = $pdo->prepare($sqlCliente);
    $stmtCliente->execute([
        ':nombre_cliente' => trim($nombres . ' ' . $apellidos),
        ':celular_cliente' => $telefono,
        ':email_cliente' => $email,
        ':direccion' => $direccion,
        ':id_usuario' => $idUsuario
    ]);

    $pdo->commit();
    session_regenerate_id(true);

    $_SESSION['sesion_id'] = $idUsuario;
    $_SESSION['sesion_nombres'] = $nombres;
    $_SESSION['sesion_email'] = $email;
    $_SESSION['sesion_id_rol'] = $idRolCliente;
    $_SESSION['sesion_rol'] = 'CLIENTE';
    $_SESSION['success_registro'] = '¡Registro exitoso! Bienvenido/a.';

    if (!empty($_SESSION['carrito_guest']) && is_array($_SESSION['carrito_guest'])) {
        $_SESSION['carrito'] = $_SESSION['carrito_guest'];
        unset($_SESSION['carrito_guest']);
    }

    header('Location: ' . $URL . '/indexx.php');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['error_registro'] = 'Error al registrar usuario: ' . $e->getMessage();
    header('Location: ' . $formularioRegistro);
    exit;
}
