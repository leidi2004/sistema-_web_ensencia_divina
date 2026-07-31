<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Devuelve el rol actual en mayúsculas y sin espacios adicionales.
 */
function rolActual(): string
{
    return strtoupper(trim((string) ($_SESSION['sesion_rol'] ?? '')));
}

/**
 * Indica si existe una sesión válida.
 */
function usuarioAutenticado(): bool
{
    return !empty($_SESSION['sesion_id']) && rolActual() !== '';
}

function esAdministrador(): bool
{
    return rolActual() === 'ADMINISTRADOR';
}

function esVendedor(): bool
{
    return rolActual() === 'VENDEDOR';
}

function esCliente(): bool
{
    return rolActual() === 'CLIENTE';
}

/**
 * Restringe el acceso a los roles indicados.
 *
 * @param array<int, string> $rolesPermitidos
 */
function exigirRoles(array $rolesPermitidos, bool $respuestaAjax = false): void
{
    global $URL;

    $rolesPermitidos = array_map(
        static fn(string $rol): string => strtoupper(trim($rol)),
        $rolesPermitidos
    );

    $autenticado = usuarioAutenticado();
    $rol = rolActual();

    if ($autenticado && in_array($rol, $rolesPermitidos, true)) {
        return;
    }

    $mensaje = $autenticado
        ? 'No tienes permiso para realizar esta operación.'
        : 'Debes iniciar sesión.';

    if ($respuestaAjax) {
        http_response_code($autenticado ? 403 : 401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => $mensaje,
            'mensaje' => $mensaje
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $_SESSION['error_acceso'] = $mensaje;

    if (!$autenticado) {
        header('Location: ' . $URL . '/app/views/login/');
    } elseif ($rol === 'CLIENTE') {
        header('Location: ' . $URL . '/indexx.php');
    } else {
        header('Location: ' . $URL . '/app/views/dashboard/');
    }

    exit;
}
