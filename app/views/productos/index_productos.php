<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles([
    'ADMINISTRADOR',
    'VENDEDOR'
]);

$esAdministrador = esAdministrador();

/*
 * Inicializamos las variables para evitar errores de Intelephense.
 * Los controladores llenarán estos arreglos.
 */
$categorias = [];
$productos_datos = [];

require_once __DIR__ . '/../../controllers/categorias/listado_de_categorias.php';
require_once __DIR__ . '/../../controllers/productos/listado_de_productos.php';

require_once __DIR__ . '/../../../layout/panel.admin.php';

?>
<link rel="stylesheet" href="<?php echo $URL; ?>/public/css/style.css">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<div class="content-wrapper">
    <!-- Encabezado -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Listado de Productos</h1>
                </div>
            </div>
        </div>
    </div>
    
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
        .btn-rojo {
            background-color: rgb(122, 55, 47);
            color: #000;
            border: none;
        }
        .btn-rojo:hover {
            background-color: rgb(162, 57, 57);
        }
        .btn-celeste {
            background-color: rgb(59, 125, 150);
            color: #000;
            border: none;
        }
        .btn-celeste:hover {
            background-color: rgb(85, 176, 179);
        }
        .dataTables_wrapper .dataTables_length select {
            padding: 5px;
            border-radius: 4px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 4px;
            padding: 5px 10px;
        }
        .producto-imagen {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .preview-imagen {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }
        .imagen-contenedor {
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
    
    <!-- Contenido principal -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-danger">
                        <div class="card-header" style="background-color: #2196F3;">
                            <?php if ($esAdministrador): ?>
                                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#ModalCreateProducto">
                                    Agregar Producto
                                </button>
                            <?php else: ?>
                                <span class="text-white font-weight-bold">
                                    Consulta de productos
                                </span>
                            <?php endif; ?>
                            <div class="card-tools">
                                <button type="button" class="btn btn-rosado" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="tabla_productos" class="table table-hover table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Imagen</th>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Stock</th>
                                        <th>Precio</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($productos_datos)) { ?>
                                    <?php foreach ($productos_datos as $producto) { ?>
                                    <tr>
                                        <td><?php echo $producto['id_producto']; ?></td>
                                        <td>
                                            <?php if (!empty($producto['imagen_producto']) && file_exists('../../../public/images/productos/' . $producto['imagen_producto'])) { ?>
                                                <img src="../../../public/images/productos/<?php echo $producto['imagen_producto']; ?>" 
                                                     class="producto-imagen" alt="Producto">
                                            <?php } else { ?>
                                                <img src="../../../public/images/productos/default.png" 
                                                     class="producto-imagen" alt="Sin imagen">
                                            <?php } ?>
                                        </td>
                                        <td><?php echo $producto['codigo_producto']; ?></td>
                                        <td><?php echo $producto['nombre_producto']; ?></td>
                                        <td><?php echo $producto['descripcion_producto']; ?></td>
                                        <td><?php echo $producto['stock']; ?></td>
                                        <td>S/ <?php echo number_format($producto['precio_venta'], 2); ?></td>
                                        <td>
                                            <center>
                                                <div class="btn-group">
                                                    <!-- Ver -->
                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="VerDetalleProducto(
                                                        '<?php echo $producto['id_producto']; ?>', 
                                                        '<?php echo $producto['codigo_producto']; ?>', 
                                                        '<?php echo addslashes($producto['nombre_producto']); ?>',
                                                        '<?php echo addslashes($producto['descripcion_producto']); ?>',
                                                        '<?php echo $producto['stock']; ?>',
                                                        '<?php echo $producto['precio_venta']; ?>',
                                                        '<?php echo $producto['id_categoria']; ?>',
                                                        '<?php echo $producto['imagen_producto']; ?>')"
                                                        data-toggle="modal" data-target="#ModalViewProducto">
                                                        <i class="far fa-eye"></i>
                                                    </button>

                                                    <?php if ($esAdministrador): ?>
                                                        <!-- Editar -->
                                                        <button type="button" class="btn btn-success btn-sm"
                                                            onclick="CargarDatosProductoActualiza(
                                                            '<?php echo $producto['id_producto']; ?>',
                                                            '<?php echo $producto['codigo_producto']; ?>',
                                                            '<?php echo addslashes($producto['nombre_producto']); ?>',
                                                            '<?php echo addslashes($producto['descripcion_producto']); ?>',
                                                            '<?php echo $producto['stock']; ?>',
                                                            '<?php echo $producto['precio_venta']; ?>',
                                                            '<?php echo $producto['id_categoria']; ?>',
                                                            '<?php echo $producto['imagen_producto']; ?>')"
                                                            data-toggle="modal" data-target="#ModalUpdateProducto">
                                                            <i class="far fa-edit"></i>
                                                        </button>

                                                        <!-- Eliminar -->
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="ConfirmarEliminarProducto(
                                                            '<?php echo $producto['id_producto']; ?>',
                                                            '<?php echo addslashes($producto['nombre_producto']); ?>',
                                                            '<?php echo $producto['imagen_producto']; ?>')">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    <?php endif; ?>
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

    <?php if ($esAdministrador): ?>

    <!-- Modal Crear Producto -->
    <div class="modal fade" id="ModalCreateProducto" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #2196F3;">
                    <h5 class="btn btn-danger">Agregar Producto</h5>
                    <button type="button" class="btn btn-rosado" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="form_create_producto" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <!-- Columna izquierda: Imagen -->
                            <div class="col-md-4">
                                <div class="imagen-contenedor">
                                    <label>Imagen del Producto</label>
                                    <div>
                                        <img id="preview_imagen_create" src="../../../public/images/productos/default.png" 
                                             class="preview-imagen" alt="Preview">
                                    </div>
                                    <div class="input-group mt-3">
                                        <input type="file" id="imagen_producto" name="imagen_producto" 
                                               class="form-control" accept="image/*" onchange="previewImage(this, 'preview_imagen_create')">
                                    </div>
                                </div>
                            </div>

                            <!-- Columna derecha: Datos -->
                            <div class="col-md-8">
                                <!-- Código Producto -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                    </div>
                                    <input type="text" id="codigo_producto" name="codigo_producto" 
                                           class="form-control" placeholder="Código del producto" required>
                                </div>

                                <!-- Nombre Producto -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    </div>
                                    <input type="text" id="nombre_producto" name="nombre_producto" 
                                           class="form-control" placeholder="Nombre del producto" required>
                                </div>

                                <!-- Descripción Producto -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                    </div>
                                    <textarea id="descripcion_producto" name="descripcion_producto" 
                                              class="form-control" placeholder="Descripción" rows="2"></textarea>
                                </div>

                                <!-- Stock -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                                    </div>
                                    <input type="number" id="stock" name="stock" 
                                           class="form-control" placeholder="Stock" required>
                                </div>

                                <!-- Precio de Venta -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                    </div>
                                    <input type="number" step="0.01" id="precio_venta" name="precio_venta" 
                                           class="form-control" placeholder="Precio de venta" required>
                                </div>

                                <!-- Categoría -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-list"></i></span>
                                    </div>
                                    <select id="id_categoria" name="id_categoria" class="form-control" required>
                                        <option value="">Seleccione una categoría</option>
                                        <?php foreach ($categorias as $categoria) { ?>
                                            <option value="<?php echo $categoria['id_categoria']; ?>">
                                                <?php echo $categoria['nombre_categoria']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger" id="btn_create">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Actualizar Producto -->
    <div class="modal fade" id="ModalUpdateProducto" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title">Actualizar Producto</h5>
                    <button type="button" class="btn btn-verde" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="form_update_producto" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="id_producto_update" name="id_producto">
                        <input type="hidden" id="imagen_actual" name="imagen_actual">

                        <div class="row">
                            <!-- Columna izquierda: Imagen -->
                            <div class="col-md-4">
                                <div class="imagen-contenedor">
                                    <label>Imagen del Producto</label>
                                    <div>
                                        <img id="preview_imagen_update" src="../../../public/images/productos/default.png" 
                                             class="preview-imagen" alt="Preview">
                                    </div>
                                    <div class="input-group mt-3">
                                        <input type="file" id="imagen_producto_update" name="imagen_producto" 
                                               class="form-control" accept="image/*" onchange="previewImage(this, 'preview_imagen_update')">
                                    </div>
                                    <small class="text-muted">Dejar vacío para mantener imagen actual</small>
                                </div>
                            </div>

                            <!-- Columna derecha: Datos -->
                            <div class="col-md-8">
                                <!-- Código Producto -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                    </div>
                                    <input type="text" id="codigo_producto_update" name="codigo_producto" 
                                           class="form-control" placeholder="Código" required>
                                </div>

                                <!-- Nombre Producto -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    </div>
                                    <input type="text" id="nombre_producto_update" name="nombre_producto" 
                                           class="form-control" placeholder="Nombre" required>
                                </div>

                                <!-- Descripción -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                    </div>
                                    <textarea id="descripcion_producto_update" name="descripcion_producto" 
                                              class="form-control" placeholder="Descripción" rows="2"></textarea>
                                </div>

                                <!-- Stock -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                                    </div>
                                    <input type="number" id="stock_update" name="stock" 
                                           class="form-control" placeholder="Stock" required>
                                </div>

                                <!-- Precio -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                    </div>
                                    <input type="number" step="0.01" id="precio_venta_update" name="precio_venta" 
                                           class="form-control" placeholder="Precio" required>
                                </div>

                                <!-- Categoría -->
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-list"></i></span>
                                    </div>
                                    <select id="id_categoria_update" name="id_categoria" class="form-control" required>
                                        <option value="">Seleccione una categoría</option>
                                        <?php foreach ($categorias as $categoria) { ?>
                                            <option value="<?php echo $categoria['id_categoria']; ?>">
                                                <?php echo $categoria['nombre_categoria']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success" id="btn_update">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php endif; ?>

    <!-- Modal Ver Detalles -->
    <div class="modal fade" id="ModalViewProducto" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title">Detalles del Producto</h5>
                    <button type="button" class="btn btn-celeste" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img id="imagen_producto_view" src="../../../public/images/productos/default.png" 
                                 class="preview-imagen" alt="Producto">
                        </div>
                        <div class="col-md-8">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                </div>
                                <input type="text" id="id_producto_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                </div>
                                <input type="text" id="codigo_producto_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                </div>
                                <input type="text" id="nombre_producto_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                </div>
                                <input type="text" id="descripcion_producto_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                                </div>
                                <input type="number" id="stock_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                </div>
                                <input type="text" id="precio_venta_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-list"></i></span>
                                </div>
                                <input type="text" id="categoria_view" class="form-control" readonly style="background-color:#f5f5f5;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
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
    const categoriasProductos = <?php
        echo json_encode(
            array_column($categorias, 'nombre_categoria', 'id_categoria'),
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_HEX_APOS |
            JSON_HEX_QUOT
        );
    ?>;

    // Preview de imagen
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#' + previewId).attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Cargar datos para actualizar
    function CargarDatosProductoActualiza(id_producto, codigo_producto, nombre_producto, descripcion_producto, stock, precio_venta, id_categoria, imagen_producto) {
        $('#id_producto_update').val(id_producto);
        $('#codigo_producto_update').val(codigo_producto);
        $('#nombre_producto_update').val(nombre_producto);
        $('#descripcion_producto_update').val(descripcion_producto);
        $('#stock_update').val(stock);
        $('#precio_venta_update').val(precio_venta);
        $('#id_categoria_update').val(id_categoria);
        $('#imagen_actual').val(imagen_producto);
        
        // Mostrar imagen actual
        if (imagen_producto) {
            $('#preview_imagen_update').attr('src', '../../../public/images/productos/' + imagen_producto);
        } else {
            $('#preview_imagen_update').attr('src', '../../../public/images/productos/default.png');
        }
    }

    // Ver detalles del producto
    function VerDetalleProducto(id_producto, codigo_producto, nombre_producto, descripcion_producto, stock, precio_venta, id_categoria, imagen_producto) {
        $('#id_producto_view').val(id_producto);
        $('#codigo_producto_view').val(codigo_producto);
        $('#nombre_producto_view').val(nombre_producto);
        $('#descripcion_producto_view').val(descripcion_producto);
        $('#stock_view').val(stock);
        $('#precio_venta_view').val('S/ ' + parseFloat(precio_venta).toFixed(2));
        
        // Mostrar imagen
        if (imagen_producto) {
            $('#imagen_producto_view').attr('src', '../../../public/images/productos/' + imagen_producto);
        } else {
            $('#imagen_producto_view').attr('src', '../../../public/images/productos/default.png');
        }
        
        // Buscar nombre de categoría de forma segura
        const categoriaNombre =
            categoriasProductos[String(id_categoria)] || 'No asignada';

        $('#categoria_view').val(categoriaNombre);
    }

    // Confirmar eliminar producto
    function ConfirmarEliminarProducto(id_producto, nombre_producto, imagen_producto) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¿Deseas eliminar el producto: " + nombre_producto + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Eliminando...',
                    text: 'Por favor espera',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                var url = "../../../app/controllers/productos/delete_productos.php";
                $.post(url, { 
                    id_producto: id_producto,
                    imagen_producto: imagen_producto
                }, function (datos) {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: '¡Eliminado!',
                        text: 'El producto ha sido eliminado correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                }).fail(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al eliminar el producto'
                    });
                });
            }
        });
    }

    $(document).ready(function () {
        // Inicializar DataTables
        $('#tabla_productos').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "language": {
                "lengthMenu": "Mostrar _MENU_ productos por página",
                "zeroRecords": "No se encontraron productos",
                "info": "Mostrando página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay productos disponibles",
                "infoFiltered": "(filtrado de _MAX_ productos totales)",
                "search": "Buscar:",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "lengthMenu": [[5,10, 20, 50, 100, -1], [5, 10,20, 50, 100, "Todos"]],
            "pageLength": 5,
            "order": [[0, 'asc']]
        });

        // Crear Producto
        $('#form_create_producto').submit(function (e) {
            e.preventDefault();
            
            var formData = new FormData(this);

            Swal.fire({
                title: 'Guardando...',
                text: 'Por favor espera',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../../../app/controllers/productos/create.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(datos) {
                    Swal.close();
                    $('#ModalCreateProducto').modal('hide');
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Producto Agregado!',
                        text: 'El producto se ha guardado correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al guardar el producto'
                    });
                }
            });
        });

        // Actualizar Producto
        $('#form_update_producto').submit(function (e) {
            e.preventDefault();
            
            var formData = new FormData(this);

            Swal.fire({
                title: 'Actualizando...',
                text: 'Por favor espera',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../../../app/controllers/productos/update_productos.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(datos) {
                    Swal.close();
                    $('#ModalUpdateProducto').modal('hide');
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Producto Actualizado!',
                        text: 'El producto se ha actualizado correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al actualizar el producto'
                    });
                }
            });
        });

        // Limpiar formulario cuando se cierra el modal de crear
        $('#ModalCreateProducto').on('hidden.bs.modal', function () {
            $('#form_create_producto')[0].reset();
            $('#preview_imagen_create').attr('src', '../../../public/images/productos/default.png');
        });

        // Limpiar formulario cuando se cierra el modal de actualizar
        $('#ModalUpdateProducto').on('hidden.bs.modal', function () {
            $('#form_update_producto')[0].reset();
            $('#preview_imagen_update').attr('src', '../../../public/images/productos/default.png');
        });
    });
</script>