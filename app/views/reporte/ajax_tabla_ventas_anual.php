<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles(['ADMINISTRADOR'], true);

$anio = filter_input(INPUT_POST, 'anio', FILTER_VALIDATE_INT) ?: (int) date('Y');
$pagina = max(1, filter_input(INPUT_POST, 'pagina', FILTER_VALIDATE_INT) ?: 1);
$registrosPorPagina = 10;
$offset = ($pagina - 1) * $registrosPorPagina;

$stmtResumen = $pdo->prepare("
    SELECT
        COUNT(*) AS cantidad,
        COALESCE(SUM(total), 0) AS total,
        COALESCE(AVG(total), 0) AS promedio,
        COALESCE(MAX(total), 0) AS venta_mayor
    FROM ventas
    WHERE YEAR(fecha_venta) = :anio
");
$stmtResumen->execute([':anio' => $anio]);
$resumen = $stmtResumen->fetch(PDO::FETCH_ASSOC);

$totalRegistros = (int) $resumen['cantidad'];
$totalPaginas = max(1, (int) ceil($totalRegistros / $registrosPorPagina));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $registrosPorPagina;

$sql = "
    SELECT
        v.id_venta,
        v.fecha_venta,
        c.nombre_cliente,
        u.nombres AS usuario,
        v.total
    FROM ventas AS v
    INNER JOIN clientes AS c
        ON v.id_cliente = c.id_cliente
    INNER JOIN usuarios AS u
        ON v.id_usuario = u.id_usuario
    WHERE YEAR(v.fecha_venta) = :anio
    ORDER BY v.fecha_venta DESC, v.id_venta DESC
    LIMIT :offset, :limite
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':anio', $anio, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limite', $registrosPorPagina, PDO::PARAM_INT);
$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-3">
    <div class="col-md-3 mb-2">
        <div class="alert alert-light border mb-0"><strong>Ventas:</strong> <?php echo $totalRegistros; ?></div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="alert alert-light border mb-0"><strong>Total:</strong> S/ <?php echo number_format((float) $resumen['total'], 2); ?></div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="alert alert-light border mb-0"><strong>Promedio:</strong> S/ <?php echo number_format((float) $resumen['promedio'], 2); ?></div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="alert alert-light border mb-0"><strong>Mayor venta:</strong> S/ <?php echo number_format((float) $resumen['venta_mayor'], 2); ?></div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Usuario</th>
                <th class="text-right">Total pagado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$ventas): ?>
                <tr><td colspan="5" class="text-center text-muted">No hay ventas registradas para el año seleccionado.</td></tr>
            <?php else: ?>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?php echo (int) $venta['id_venta']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime((string) $venta['fecha_venta'])); ?></td>
                        <td><?php echo htmlspecialchars((string) $venta['nombre_cliente'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $venta['usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-right">S/ <?php echo number_format((float) $venta['total'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPaginas > 1): ?>
<nav aria-label="Paginación de ventas anuales">
    <ul class="pagination pagination-sm justify-content-center paginacion-anual">
        <?php if ($pagina > 1): ?>
            <li class="page-item"><a class="page-link" href="#" data-page="<?php echo $pagina - 1; ?>">Anterior</a></li>
        <?php endif; ?>

        <?php
        $inicio = max(1, $pagina - 2);
        $fin = min($totalPaginas, $pagina + 2);
        for ($numero = $inicio; $numero <= $fin; $numero++):
        ?>
            <li class="page-item <?php echo $numero === $pagina ? 'active' : ''; ?>">
                <a class="page-link" href="#" data-page="<?php echo $numero; ?>"><?php echo $numero; ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
            <li class="page-item"><a class="page-link" href="#" data-page="<?php echo $pagina + 1; ?>">Siguiente</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
