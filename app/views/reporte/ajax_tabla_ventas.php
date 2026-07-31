<?php
include_once('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


$fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-01');
$fecha_fin = $_POST['fecha_fin'] ?? date('Y-m-d');
$id_cliente = $_POST['id_cliente'] ?? '';
$id_usuario = $_POST['id_usuario'] ?? '';
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;

$registros_por_pagina = 10;
$offset = ($pagina - 1) * $registros_por_pagina;

// Condiciones dinámicas
$condiciones = "v.fecha_venta BETWEEN :fecha_inicio AND :fecha_fin";
$params = [
  ':fecha_inicio' => $fecha_inicio,
  ':fecha_fin' => $fecha_fin
];

if (!empty($id_cliente)) {
  $condiciones .= " AND v.id_cliente = :id_cliente";
  $params[':id_cliente'] = $id_cliente;
}

if (!empty($id_usuario)) {
  $condiciones .= " AND v.id_usuario = :id_usuario";
  $params[':id_usuario'] = $id_usuario;
}

// Total de registros
$sql_total = "SELECT COUNT(*) FROM ventas v WHERE $condiciones";
$stmt_total = $pdo->prepare($sql_total);
foreach ($params as $key => $val) {
  $stmt_total->bindValue($key, $val);
}
$stmt_total->execute();
$total_registros = $stmt_total->fetchColumn();
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Datos
$sql = "SELECT v.id_venta, v.fecha_venta, c.nombre_cliente, u.nombres AS usuario, v.total
        FROM ventas v
        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
        INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
        WHERE $condiciones
        ORDER BY v.fecha_venta DESC
        LIMIT :offset, :regs";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $val) {
  $stmt->bindValue($key, $val);
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':regs', $registros_por_pagina, PDO::PARAM_INT);
$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Render tabla
$total_general = 0;
?>

<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>ID Venta</th>
      <th>Fecha</th>
      <th>Cliente</th>
      <th>Usuario</th>
      <th>Total Pagado</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($ventas as $venta): $total_general += $venta['total']; ?>
    <tr>
      <td><?= $venta['id_venta']; ?></td>
      <td><?= $venta['fecha_venta']; ?></td>
      <td><?= $venta['nombre_cliente']; ?></td>
      <td><?= $venta['usuario']; ?></td>
      <td>S/. <?= number_format($venta['total'], 2); ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5">
        <div class="d-flex justify-content-between">
          <!-- Paginación -->
          <div>
            <nav>
              <ul class="pagination pagination-sm mb-0 paginacion-ventas">
                <?php if ($pagina > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="#" data-page="<?= $pagina - 1 ?>">Anterior</a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                  <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($pagina < $total_paginas): ?>
                <li class="page-item">
                  <a class="page-link" href="#" data-page="<?= $pagina + 1 ?>">Siguiente</a>
                </li>
                <?php endif; ?>
              </ul>
            </nav>
          </div>

          <!-- Total General -->
          <div>
            <strong>Total General:</strong> S/. <?= number_format($total_general, 2); ?>
          </div>
        </div>
      </td>
    </tr>
  </tfoot>
</table>
