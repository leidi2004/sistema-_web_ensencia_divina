<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR']);
$esAdministrador = esAdministrador();
require_once __DIR__ . '/../../controllers/clientes/listado_de_clientes.php';
require_once __DIR__ . '/../../../layout/panel.admin.php';
?>
<link rel="stylesheet" href="/public/css/style.css">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<div class="content-wrapper">
    <!-- Encabezado -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Listado de Clientes</h1>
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
        .btn-rojo {
            background-color: rgb(122, 55, 47);
            color: #000;
            border: none;
        }
        .btn-rojo:hover {
            background-color: rgb(162, 57, 57);
        }
        .btn-celeste {
            background-color: rgba(167, 79, 119, 1);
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
    </style>
    <!-- Contenido principal -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header" style="background-color: #2196F3;">
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#ModalCreateClientes">
                                Agregar Cliente
                            </button>
                            <div class="card-tools">
                                <button type="button" class="btn btn-rosado" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="tabla_clientes" class="table table-hover table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre Cliente</th>
                                        <th>DNI/RUC</th>
                                        <th>Celular</th>
                                        <th>Email</th>
                                        <th>Fecha Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($clientes_datos)) { ?>
                                    <?php foreach ($clientes_datos as $cliente) { ?>
                                    <tr>
                                        <td><?php echo ($cliente['id_cliente']); ?></td>
                                        <td><?php echo ($cliente['nombre_cliente']); ?></td>
                                        <td><?php echo ($cliente['dni_ruc_cliente']); ?></td>
                                        <td><?php echo ($cliente['celular_cliente']); ?></td>
                                        <td><?php echo ($cliente['email_cliente']); ?></td>
                                        <td><?php echo ($cliente['fyh_creacion']); ?></td>
                                        <td>
                                            <center>
                                                <div class="btn-group">
                                                    <!-- Ver -->
                                                    <button type="button" class="btn btn-info btn-sm"
                                                        onclick="VerDetalleCliente(
                                                        '<?php echo ($cliente['id_cliente']); ?>', 
                                                        '<?php echo ($cliente['nombre_cliente']); ?>', 
                                                        '<?php echo ($cliente['dni_ruc_cliente']); ?>',
                                                        '<?php echo ($cliente['celular_cliente']); ?>',
                                                        '<?php echo ($cliente['email_cliente']); ?>',
                                                        '<?php echo ($cliente['fyh_creacion']); ?>',
                                                        '<?php echo ($cliente['fyh_actualizacion']); ?>')"
                                                        data-toggle="modal" data-target="#ModalViewClientes">
                                                        <i class="far fa-eye"></i>
                                                    </button>

                                                    <!-- Editar -->
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        onclick="CargarDatosClienteActualiza(
                                                        '<?php echo ($cliente['id_cliente']); ?>',
                                                        '<?php echo ($cliente['nombre_cliente']); ?>',
                                                        '<?php echo ($cliente['dni_ruc_cliente']); ?>',
                                                        '<?php echo ($cliente['celular_cliente']); ?>',
                                                        '<?php echo ($cliente['email_cliente']); ?>')"
                                                        data-toggle="modal" data-target="#ModalUpdateClientes">
                                                        <i class="far fa-edit"></i>
                                                    </button>

                                                    <?php if ($esAdministrador): ?>
                                                    <!-- Eliminar: solo administrador -->
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="ConfirmarEliminarCliente(
                                                        '<?php echo ($cliente['id_cliente']); ?>')"
                                                        data-toggle="modal" data-target="#ModalDeleteCliente">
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

    <!-- Modal Crear Cliente -->
    <div class="modal fade" id="ModalCreateClientes" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #2196F3;">
                    <h5 class="btn btn-danger">Agregar Cliente</h5>
                    <button type="button" class="btn btn-celeste" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <!-- Nombre Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="nombre_cliente" class="form-control" placeholder="Ingrese el nombre del cliente" required>
                        </div>

                        <!-- DNI/RUC Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                            </div>
                            <input type="text" id="dni_ruc_cliente" class="form-control" placeholder="Ingrese DNI o RUC" required>
                        </div>

                        <!-- Celular Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" id="celular_cliente" class="form-control" placeholder="Ingrese el celular" required>
                        </div>

                        <!-- Email Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email_cliente" class="form-control" placeholder="Ingrese el email" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn_create">Guardar Cliente</button>
                </div>
                <div id="respuesta"></div>
            </div>
        </div>
    </div>

    <!-- Modal Actualizar Cliente -->
    <div class="modal fade" id="ModalUpdateClientes" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title">Actualizar Cliente</h5>
                    <button type="button" class="btn btn-verde" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <input type="hidden" id="id_cliente_update">

                        <!-- Nombre Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="nombre_cliente_update" class="form-control" placeholder="Ingrese el nombre del cliente" required>
                        </div>

                        <!-- DNI/RUC Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                            </div>
                            <input type="text" id="dni_ruc_cliente_update" class="form-control" placeholder="Ingrese DNI o RUC" required>
                        </div>

                        <!-- Celular Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" id="celular_cliente_update" class="form-control" placeholder="Ingrese el celular" required>
                        </div>

                        <!-- Email Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email_cliente_update" class="form-control" placeholder="Ingrese el email" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="btn_update">Actualizar Cliente</button>
                </div>
                <div id="respuesta_update"></div>
            </div>
        </div>
    </div>

    <!-- Modal Ver Detalles del Cliente -->
    <div class="modal fade" id="ModalViewClientes" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title">Detalles del Cliente</h5>
                    <button type="button" class="btn btn-celeste" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <!-- ID Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            </div>
                            <input type="text" id="id_cliente_view" class="form-control" placeholder="ID Cliente" readonly style="background-color:#f5f5f5;">
                        </div>

                        <!-- Nombre Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="nombre_cliente_view" class="form-control" placeholder="Nombre del cliente" readonly style="background-color:#f5f5f5;">
                        </div>

                        <!-- DNI/RUC Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                            </div>
                            <input type="text" id="dni_ruc_cliente_view" class="form-control" placeholder="DNI/RUC" readonly style="background-color:#f5f5f5;">
                        </div>

                        <!-- Celular Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" id="celular_cliente_view" class="form-control" placeholder="Celular" readonly style="background-color:#f5f5f5;">
                        </div>

                        <!-- Email Cliente -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email_cliente_view" class="form-control" placeholder="Email" readonly style="background-color:#f5f5f5;">
                        </div>

                        <!-- Fecha Creación -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar-plus"></i></span>
                            </div>
                            <input type="text" id="fyh_creacion_view" class="form-control" placeholder="Fecha de creación" readonly style="background-color:#f5f5f5;">
                        </div>

                        <!-- Fecha Actualización -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar-edit"></i></span>
                            </div>
                            <input type="text" id="fyh_actualizacion_view" class="form-control" placeholder="Fecha de actualización" readonly style="background-color:#f5f5f5;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-end">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
                <div id="respuesta_view"></div>
            </div>
        </div>
    </div>

    <!-- Modal Eliminar Cliente -->
    <div class="modal fade" id="ModalDeleteCliente" tabindex="-1" role="dialog" aria-labelledby="modalDeleteLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title" id="modalDeleteLabel">
                        <i class="fas fa-exclamation-triangle"></i> Eliminar Cliente
                    </h5>
                    <button type="button" class="btn btn-rojo" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        <i class="fas fa-exclamation-triangle text-danger"></i>
                        ¿Estás seguro que deseas eliminar este cliente?
                    </p>
                    <input type="hidden" id="id_cliente_delete">
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn_delete">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </div>
                <div id="respuesta_delete"></div>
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

<!-- SCRIPTS UNIFICADOS -->
<script>
    // Cargar datos en formulario de edición
    function CargarDatosClienteActualiza(id_cliente, nombre_cliente, dni_ruc_cliente, celular_cliente, email_cliente) {
        $('#id_cliente_update').val(id_cliente);
        $('#nombre_cliente_update').val(nombre_cliente);
        $('#dni_ruc_cliente_update').val(dni_ruc_cliente);
        $('#celular_cliente_update').val(celular_cliente);
        $('#email_cliente_update').val(email_cliente);
    }

    // Mostrar datos en modal de Ver Detalles
    function VerDetalleCliente(id_cliente, nombre_cliente, dni_ruc_cliente, celular_cliente, email_cliente, fyh_creacion, fyh_actualizacion) {
        $('#id_cliente_view').val(id_cliente);
        $('#nombre_cliente_view').val(nombre_cliente);
        $('#dni_ruc_cliente_view').val(dni_ruc_cliente);
        $('#celular_cliente_view').val(celular_cliente);
        $('#email_cliente_view').val(email_cliente);
        $('#fyh_creacion_view').val(fyh_creacion);
        $('#fyh_actualizacion_view').val(fyh_actualizacion);
    }

    // Pasar ID al modal de confirmación para eliminar
    function ConfirmarEliminarCliente(id_cliente) {
        $('#id_cliente_delete').val(id_cliente);
    }

    $(document).ready(function () {
        // Inicializar DataTables
        $('#tabla_clientes').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "language": {
                "lengthMenu": "Mostrar _MENU_ clientes por página",
                "zeroRecords": "No se encontraron clientes",
                "info": "Mostrando página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay clientes disponibles",
                "infoFiltered": "(filtrado de _MAX_ clientes totales)",
                "search": "Buscar:",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "lengthMenu": [[5,10, 20, 50, 100, -1], [5,10, 20, 50, 100, "Todos"]],
            "pageLength": 5,
            "order": [[0, 'asc']]
        });

        // Crear Cliente
        $('#btn_create').click(function () {
            var nombre_cliente = $('#nombre_cliente').val();
            var dni_ruc_cliente = $('#dni_ruc_cliente').val();
            var celular_cliente = $('#celular_cliente').val();
            var email_cliente = $('#email_cliente').val();
            var url = "../../../app/controllers/clientes/create.php";

            // Validación básica
            if (!nombre_cliente || !dni_ruc_cliente || !celular_cliente || !email_cliente) {
                alert('Por favor complete todos los campos requeridos');
                return;
            }

            $.post(url, {
                nombre_cliente: nombre_cliente,
                dni_ruc_cliente: dni_ruc_cliente,
                celular_cliente: celular_cliente,
                email_cliente: email_cliente
            }, function (datos) {
                $('#respuesta').html(datos);
                // Recargar la lista de clientes después de agregar
                setTimeout(() => location.reload(), 1000);
            });
        });

        // Actualizar Cliente
        $('#btn_update').click(function () {
            var id_cliente = $('#id_cliente_update').val();
            var nombre_cliente = $('#nombre_cliente_update').val();
            var dni_ruc_cliente = $('#dni_ruc_cliente_update').val();
            var celular_cliente = $('#celular_cliente_update').val();
            var email_cliente = $('#email_cliente_update').val();
            var url = "../../../app/controllers/clientes/update_clientes.php";          
            // Validación básica
            if (!id_cliente || !nombre_cliente || !dni_ruc_cliente || !celular_cliente || !email_cliente) {
                alert('Por favor complete todos los campos requeridos');
                return;
            }   
            $.post(url, {
                id_cliente: id_cliente,
                nombre_cliente: nombre_cliente,
                dni_ruc_cliente: dni_ruc_cliente,
                celular_cliente: celular_cliente,
                email_cliente: email_cliente
            }, function (datos) {
                $('#respuesta_update').html(datos);
                // Recargar la lista de clientes después de actualizar
                setTimeout(() => location.reload(), 1000);
            }); 
        });     
        // Eliminar Cliente
        $('#btn_delete').click(function () {    
            var id_cliente = $('#id_cliente_delete').val();
            var url = "../../../app/controllers/clientes/delete_cliente.php";

            $.post(url, {
                id_cliente: id_cliente
            }, function (datos) {
                $('#respuesta_delete').html(datos);
                // Recargar la lista de clientes después de eliminar
                setTimeout(() => location.reload(), 1000);
            });
        });
    });
</script>