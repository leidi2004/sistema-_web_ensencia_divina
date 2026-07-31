<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);

$accion = (string) ($_GET['action'] ?? '');
$termino = trim((string) ($_GET['nombre_cliente'] ?? $_GET['termino'] ?? ''));
if ($termino === '' || !in_array($accion, ['buscar_clientes', 'buscar_clientes_completo'], true)) {
    exit;
}

$stmt = $pdo->prepare("SELECT id_cliente, nombre_cliente, dni_ruc_cliente, celular_cliente, email_cliente
    FROM clientes
    WHERE nombre_cliente LIKE :termino
       OR dni_ruc_cliente LIKE :termino
       OR email_cliente LIKE :termino
    ORDER BY nombre_cliente
    LIMIT 15");
$stmt->execute([':termino' => '%' . $termino . '%']);

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $cliente) {
    echo '<a href="#" class="dropdown-item agregar-cliente"'
        . ' data-id="' . (int) $cliente['id_cliente'] . '"'
        . ' data-nombre="' . htmlspecialchars($cliente['nombre_cliente'], ENT_QUOTES, 'UTF-8') . '"'
        . ' data-celular="' . htmlspecialchars($cliente['celular_cliente'], ENT_QUOTES, 'UTF-8') . '"'
        . ' data-dni="' . htmlspecialchars($cliente['dni_ruc_cliente'], ENT_QUOTES, 'UTF-8') . '"'
        . ' data-email="' . htmlspecialchars($cliente['email_cliente'], ENT_QUOTES, 'UTF-8') . '">'
        . '<strong>' . htmlspecialchars($cliente['nombre_cliente'], ENT_QUOTES, 'UTF-8') . '</strong><br>'
        . '<small>DNI/RUC: ' . htmlspecialchars($cliente['dni_ruc_cliente'], ENT_QUOTES, 'UTF-8') . '</small></a>';
}
