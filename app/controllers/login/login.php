<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $URL . '/app/views/login/');
    exit;
}

$emailUser = trim((string) ($_POST['email_user'] ?? ''));
$passwordUser = (string) ($_POST['password_user'] ?? '');

if ($emailUser === '' || $passwordUser === '') {
    $_SESSION['error_login'] = 'Completa el correo y la contraseña.';
    header('Location: ' . $URL . '/app/views/login/');
    exit;
}

$sql = "SELECT
            u.id_usuario,
            u.nombres,
            u.email,
            u.password_user,
            u.id_rol,
            u.estado,
            r.rol
        FROM usuarios AS u
        INNER JOIN roles AS r ON u.id_rol = r.id_rol
        WHERE u.email = :email
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([':email' => $emailUser]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

$cuentaActiva = $usuario
    && (!array_key_exists('estado', $usuario) || (int) $usuario['estado'] === 1);

if ($usuario && $cuentaActiva && password_verify($passwordUser, $usuario['password_user'])) {
    session_regenerate_id(true);

    $rol = strtoupper(trim((string) $usuario['rol']));

    $_SESSION['sesion_id'] = (int) $usuario['id_usuario'];
    $_SESSION['sesion_email'] = $usuario['email'];
    $_SESSION['sesion_nombres'] = $usuario['nombres'];
    $_SESSION['sesion_id_rol'] = (int) $usuario['id_rol'];
    $_SESSION['sesion_rol'] = $rol;

    if ($rol === 'ADMINISTRADOR' || $rol === 'VENDEDOR') {
        header('Location: ' . $URL . '/app/views/dashboard/');
        exit;
    }

    if ($rol === 'CLIENTE') {
        header('Location: ' . $URL . '/indexx.php');
        exit;
    }

    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['error_login'] = 'La cuenta no tiene un rol válido.';
    header('Location: ' . $URL . '/app/views/login/');
    exit;
}

$_SESSION['error_login'] = $cuentaActiva
    ? 'Correo o contraseña incorrectos.'
    : 'La cuenta se encuentra desactivada.';

header('Location: ' . $URL . '/app/views/login/');
exit;
