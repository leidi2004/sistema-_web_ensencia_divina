<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR']);

$esAdministrador = esAdministrador();
$idUsuarioSesion = (int) $_SESSION['sesion_id'];
$idVentaFiltro = filter_input(INPUT_GET, 'id_venta', FILTER_VALIDATE_INT);

$condiciones = [];
$parametros = [];
if ($idVentaFiltro) {
    $condiciones[] = 'dv.id_venta = :id_venta';
    $parametros[':id_venta'] = $idVentaFiltro;
}
if (!$esAdministrador) {
    $condiciones[] = 'v.id_usuario = :id_usuario';
    $parametros[':id_usuario'] = $idUsuarioSesion;
}

$sqlDetalles = "SELECT
    dv.id_detalle, dv.id_venta, dv.id_producto, dv.cantidad,
    dv.precio_unitario, dv.subtotal, dv.fyh_creacion,
    p.codigo_producto, p.nombre_producto, p.descripcion_producto,
    v.fecha_venta, v.subtotal AS subtotal_venta, v.igv,
    v.total AS total_venta, c.nombre_cliente,
    u.nombres AS nombre_usuario
FROM detalle_ventas dv
INNER JOIN productos p ON dv.id_producto = p.id_producto
INNER JOIN ventas v ON dv.id_venta = v.id_venta
INNER JOIN clientes c ON v.id_cliente = c.id_cliente
INNER JOIN usuarios u ON v.id_usuario = u.id_usuario";
if ($condiciones) {
    $sqlDetalles .= ' WHERE ' . implode(' AND ', $condiciones);
}
$sqlDetalles .= ' ORDER BY dv.id_venta DESC, dv.id_detalle ASC';
$stmt = $pdo->prepare($sqlDetalles);
$stmt->execute($parametros);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlVentas = "SELECT v.id_venta, v.fecha_venta, c.nombre_cliente
FROM ventas v
INNER JOIN clientes c ON v.id_cliente = c.id_cliente";
$paramsVentas = [];
if (!$esAdministrador) {
    $sqlVentas .= ' WHERE v.id_usuario = :id_usuario';
    $paramsVentas[':id_usuario'] = $idUsuarioSesion;
}
$sqlVentas .= ' ORDER BY v.id_venta DESC';
$stmtVentas = $pdo->prepare($sqlVentas);
$stmtVentas->execute($paramsVentas);
$ventas = $stmtVentas->fetchAll(PDO::FETCH_ASSOC);

$id_venta_filtro = $idVentaFiltro;
require_once __DIR__ . '/../../../layout/panel.admin.php';
?>
<link rel="stylesheet" href="<?php echo $URL; ?>/public/css/style.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<div class="content-wrapper">
    <!-- Encabezado -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Detalle de Ventas</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Estilo para botones -->
    <style>
        .btn-rosado {
            background-color: #ffc0cb;
            color: #000;
            border: none;
        }
        .btn-rosado:hover {
            background-color: #ffb6c1;
        }
        .btn-verde {
            background-color: rgb(103, 225, 120);
            color: #000;
            border: none;
        }
        .btn-verde:hover {
            background-color: rgb(149, 223, 170);
        }
        .btn-celeste {
            background-color: rgb(59, 125, 150);
            color: #000;
            border: none;
        }
        .btn-celeste:hover {
            background-color: rgb(85, 176, 179);
        }
        /* Estilos personalizados para DataTables */
        .dataTables_wrapper .dataTables_length select {
            padding: 5px;
            border-radius: 4px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 4px;
            padding: 5px 10px;
        }
        .badge-venta {
            background-color: #17a2b8;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9em;
        }
        .badge-producto {
            background-color: #6c757d;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9em;
        }
        .precio-unitario {
            color: #28a745;
            font-weight: bold;
        }
        .subtotal {
            color: #007bff;
            font-weight: bold;
            font-size: 1.1em;
        }
    </style>

    <!-- Contenido principal -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header" style="background-color: #007bff;">
                            <h3 class="card-title">
                                <i class="fas fa-receipt"></i> Lista de Detalles
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-celeste" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Filtro por Venta -->
                        <div class="card-body" style="background-color: #f8f9fa; padding: 15px;">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="filtro_venta"><i class="fas fa-filter"></i> Filtrar por Venta:</label>
                                    <select id="filtro_venta" class="form-control">
                                        <option value="">-- Todas las Ventas --</option>
                                        <?php foreach ($ventas as $venta): ?>
                                            <option value="<?= $venta['id_venta'] ?>" <?= ($id_venta_filtro == $venta['id_venta']) ? 'selected' : '' ?>>
                                                Venta #<?= $venta['id_venta'] ?> - <?= $venta['nombre_cliente'] ?> (<?= date('d/m/Y', strtotime($venta['fecha_venta'])) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2" style="padding-top: 32px;">
                                    <button class="btn btn-secondary" onclick="limpiarFiltro()">
                                        <i class="fas fa-times"></i> Limpiar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <table id="tabla_detalle_ventas" class="table table-hover table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Venta</th>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unit.</th>
                                        <th>Subtotal</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($detalles)) { ?>
                                    <?php foreach ($detalles as $detalle) { ?>
                                    <tr>
                                        <td><?php echo $detalle['id_detalle']; ?></td>
                                        <td>
                                            <span class="badge-venta">#<?php echo $detalle['id_venta']; ?></span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($detalle['fecha_venta'])); ?></td>
                                        <td><?php echo htmlspecialchars($detalle['nombre_cliente']); ?></td>
                                        <td>
                                            <span class="badge-producto"><?php echo htmlspecialchars($detalle['codigo_producto']); ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($detalle['nombre_producto']); ?></strong>
                                            <?php if ($detalle['descripcion_producto']): ?>
                                                <br><small style="color: #6c757d;"><?php echo htmlspecialchars($detalle['descripcion_producto']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo number_format($detalle['cantidad'], 2); ?></td>
                                        <td>
                                            <span class="precio-unitario">S/ <?php echo number_format($detalle['precio_unitario'], 2); ?></span>
                                        </td>
                                        <td>
                                            <span class="subtotal">S/ <?php echo number_format($detalle['subtotal'], 2); ?></span>
                                        </td>
                                        <td>
                                            <center>
                                                <div class="btn-group">
                                                    <!-- Ver -->
                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="VerDetalleVenta(
                                                        '<?php echo $detalle['id_detalle']; ?>', 
                                                        '<?php echo $detalle['id_venta']; ?>', 
                                                        '<?php echo date('d/m/Y H:i', strtotime($detalle['fecha_venta'])); ?>',
                                                        '<?php echo htmlspecialchars($detalle['nombre_cliente']); ?>',
                                                        '<?php echo htmlspecialchars($detalle['codigo_producto']); ?>',
                                                        '<?php echo htmlspecialchars($detalle['nombre_producto']); ?>',
                                                        '<?php echo htmlspecialchars($detalle['descripcion_producto']); ?>',
                                                        '<?php echo $detalle['cantidad']; ?>',
                                                        '<?php echo $detalle['precio_unitario']; ?>',
                                                        '<?php echo $detalle['subtotal']; ?>',
                                                        '<?php echo $detalle['subtotal_venta']; ?>',
                                                        '<?php echo $detalle['igv']; ?>',
                                                        '<?php echo $detalle['total_venta']; ?>',
                                                        '<?php echo htmlspecialchars($detalle['nombre_usuario']); ?>')"
                                                        data-toggle="modal" data-target="#ModalViewDetalle">
                                                        <i class="far fa-eye"></i>
                                                    </button>
                                                </div>
                                            </center>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ver Detalles -->
    <div class="modal fade" id="ModalViewDetalle" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detalles de la Venta</h5>
                    <button type="button" class="btn btn-celeste" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 style="color: #007bff;">Información de la Venta</h5>
                            <hr>
                            <!-- ID Detalle -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                </div>
                                <input type="text" id="id_detalle_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- ID Venta -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-receipt"></i></span>
                                </div>
                                <input type="text" id="id_venta_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Fecha -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="fecha_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Cliente -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" id="cliente_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Usuario -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                </div>
                                <input type="text" id="usuario_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5 style="color: #28a745;">Información del Producto</h5>
                            <hr>
                            <!-- Código -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                </div>
                                <input type="text" id="codigo_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Producto -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-box"></i></span>
                                </div>
                                <input type="text" id="producto_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Descripción -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-info"></i></span>
                                </div>
                                <input type="text" id="descripcion_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Cantidad -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-sort-numeric-up"></i></span>
                                </div>
                                <input type="text" id="cantidad_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Precio Unitario -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                </div>
                                <input type="text" id="precio_unitario_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>

                            <!-- Subtotal -->
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calculator"></i></span>
                                </div>
                                <input type="text" id="subtotal_view" class="form-control" readonly style="background-color:#f5f5f5; font-weight: bold; color: #007bff;">
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5 style="color: #dc3545;">Totales de la Venta</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Subtotal</span>
                                </div>
                                <input type="text" id="subtotal_venta_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">IGV</span>
                                </div>
                                <input type="text" id="igv_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Total</span>
                                </div>
                                <input type="text" id="total_venta_view" class="form-control" readonly style="background-color:#f5f5f5; font-weight: bold; color: #dc3545;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-end">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

</div>
<?php include('../../../layout/footer.php'); ?>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Filtrar por venta
    $('#filtro_venta').change(function() {
        const idVenta = $(this).val();
        if (idVenta) {
            window.location.href = '?id_venta=' + idVenta;
        } else {
            window.location.href = window.location.pathname;
        }
    });

    function limpiarFiltro() {
        window.location.href = window.location.pathname;
    }

    // Mostrar datos en modal
    function VerDetalleVenta(id_detalle, id_venta, fecha, cliente, codigo, producto, descripcion, cantidad, precio_unitario, subtotal, subtotal_venta, igv, total_venta, usuario) {
        $('#id_detalle_view').val('ID Detalle: ' + id_detalle);
        $('#id_venta_view').val('Venta #' + id_venta);
        $('#fecha_view').val(fecha);
        $('#cliente_view').val(cliente);
        $('#usuario_view').val(usuario);
        $('#codigo_view').val(codigo);
        $('#producto_view').val(producto);
        $('#descripcion_view').val(descripcion || 'Sin descripción');
        $('#cantidad_view').val(cantidad);
        $('#precio_unitario_view').val('S/ ' + parseFloat(precio_unitario).toFixed(2));
        $('#subtotal_view').val('S/ ' + parseFloat(subtotal).toFixed(2));
        $('#subtotal_venta_view').val('S/ ' + parseFloat(subtotal_venta).toFixed(2));
        $('#igv_view').val('S/ ' + parseFloat(igv).toFixed(2));
        $('#total_venta_view').val('S/ ' + parseFloat(total_venta).toFixed(2));
    }

    $(document).ready(function () {
        // Inicializar DataTables
        $('#tabla_detalle_ventas').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "language": {
                "lengthMenu": "Mostrar _MENU_ registros por página",
                "zeroRecords": "No se encontraron detalles",
                "info": "Mostrando página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay detalles disponibles",
                "infoFiltered": "(filtrado de _MAX_ registros totales)",
                "search": "Buscar:",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "lengthMenu": [[5, 10, 20, 50, 100, -1], [5, 10, 20, 50, 100, "Todos"]],
            "pageLength": 10,
            "order": [[0, 'desc']]
        });
    });
</script>