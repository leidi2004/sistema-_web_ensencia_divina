<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR']);
require_once __DIR__ . '/../../controllers/roles/listado_de_roles.php';
require_once __DIR__ . '/../../../layout/panel.admin.php';
?>
<link rel="stylesheet" href="/public/css/style.css">

<div class="content-wrapper">
    <!-- Encabezado -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Listado de Roles</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-danger">
                        <div class="card-header" style="background-color: #2196F3;">
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#ModalCreateRol">
                                Agregar Rol
                            </button>
                            <div class="card-tools">
                                <button type="button" class="btn btn-rosado" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Rol</th>
                                        <th>Fecha de Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($roles)) { ?>
                                    <?php foreach ($roles as $rol) { ?>
                                        <tr>
                                            <td><?php echo $rol['id_rol']; ?></td>
                                            <td><?php echo $rol['rol']; ?></td>
                                            <td><?php echo $rol['fyh_creacion']; ?></td>
                                            <td>
                                                <center>
                                                    <div class="btn-group">
                                                        <!-- Ver -->
                                                        <button class="btn btn-info" onclick="VerDetalleRol('<?php echo $rol['id_rol']; ?>', '<?php echo $rol['rol']; ?>')" data-toggle="modal" data-target="#ModalViewRol"><i class="far fa-eye"></i></button>
                                                        <!-- Editar -->
                                                        <button class="btn btn-success" onclick="EditarRol('<?php echo $rol['id_rol']; ?>', '<?php echo $rol['rol']; ?>')" data-toggle="modal" data-target="#ModalUpdateRol"><i class="far fa-edit"></i></button>
                                                        <!-- Eliminar -->
                                                        <button class="btn btn-danger" onclick="EliminarRol('<?php echo $rol['id_rol']; ?>')" data-toggle="modal" data-target="#ModalDeleteRol"><i class="far fa-trash-alt"></i></button>
                                                    </div>
                                                </center>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr><td colspan="4" class="text-center">No hay roles registrados.</td></tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALES -->
    <!-- Modal Crear -->
    <div class="modal fade" id="ModalCreateRol">
        <div class="modal-dialog">
            <div class="modal-content">
                        <div class="card-header" style="background-color: #2196F3;">
                    <h5 class="modal-title btn btn-danger">Agregar Rol</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="rol" class="form-control" placeholder="Nombre del rol">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn_create_rol">Guardar Rol</button>
                </div>
                <div id="respuesta_create_rol"></div>
            </div>
        </div>
    </div>

    <!-- Modal Editar -->
    <div class="modal fade" id="ModalUpdateRol">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title">Editar Rol</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_rol_update">
                    <input type="text" id="rol_update" class="form-control" placeholder="Nombre del rol">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-success" id="btn_update_rol">Actualizar</button>
                </div>
                <div id="respuesta_update_rol"></div>
            </div>
        </div>
    </div>

    <!-- Modal Ver -->
    <div class="modal fade" id="ModalViewRol">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title">Detalle del Rol</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="rol_view" class="form-control" readonly style="background-color: #f5f5f5;">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Eliminar -->
    <div class="modal fade" id="ModalDeleteRol">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title">Eliminar Rol</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro que deseas eliminar este rol?</p>
                    <input type="hidden" id="id_rol_delete">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-danger" id="btn_delete_rol">Eliminar</button>
                </div>
                <div id="respuesta_delete_rol"></div>
            </div>
        </div>
    </div>
</div>

<?php include('../../../layout/footer.php'); ?>

<!-- Scripts -->
<script>
    function EditarRol(id, nombre) {
        $('#id_rol_update').val(id);
        $('#rol_update').val(nombre);
    }

    function VerDetalleRol(id, nombre) {
        $('#rol_view').val(nombre);
    }

    function EliminarRol(id) {
        $('#id_rol_delete').val(id);
    }

    $(document).ready(function () {
        $('#btn_create_rol').click(function () {
            let rol = $('#rol').val();
            $.post("../../../app/controllers/roles/create.php", { rol: rol }, function (respuesta) {
                $('#respuesta_create_rol').html(respuesta);
                setTimeout(() => location.reload(), 1000);
            });
        });

        $('#btn_update_rol').click(function () {
            let id_rol = $('#id_rol_update').val();
            let rol = $('#rol_update').val();
            $.post("../../../app/controllers/roles/update_rol.php", { id_rol: id_rol, rol: rol }, function (respuesta) {
                $('#respuesta_update_rol').html(respuesta);
                setTimeout(() => location.reload(), 1000);
            });
        });

        $('#btn_delete_rol').click(function () {
            let id_rol = $('#id_rol_delete').val();
            $.post("../../../app/controllers/roles/delete_rol.php", { id_rol: id_rol }, function (respuesta) {
                $('#respuesta_delete_rol').html(respuesta);
                setTimeout(() => location.reload(), 1000);
            });
        });
    });
</script>
