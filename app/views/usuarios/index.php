<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR']);
require_once __DIR__ . '/../../controllers/roles/listado_de_roles.php';
require_once __DIR__ . '/../../controllers/usuarios/listado_de_usuarios.php';
require_once __DIR__ . '/../../../layout/panel.admin.php';
?>
<link rel="stylesheet" href="/public/css/style.css">
<div class="content-wrapper">
    <!-- Encabezado -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Listado de Usuarios</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- Estilo para botón colapsar -->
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
    </style>
    <!-- Contenido principal -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-danger">
                        <div class="card-header" style="background-color: #2196F3;">
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#ModalCreateUsuarios">
                                Agregar Usuario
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
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($usuarios_datos)) { ?>
                                    <?php foreach ($usuarios_datos as $usuario) { ?>
                                    <tr>
                                        <td><?php echo ($usuario['id_usuario']); ?></td>
                                        <td><?php echo ($usuario['nombres']); ?></td>
                                        <td><?php echo ($usuario['email']); ?></td>
                                        <td><?php echo ($usuario['id_rol']); ?></td>
                                        <td>
                                            <center>
                                                <div class="btn-group">
                                                    <!-- Ver -->
                                                    <button type="button" class="btn btn-info"
                                                        onclick="VerDetalleUsuario(
                                                        '<?php echo ($usuario['id_usuario']); ?>', 
                                                        '<?php echo ($usuario['nombres']); ?>', 
                                                        '<?php echo ($usuario['email']); ?>',
                                                        '<?php echo ($usuario['id_rol']); ?>')"
                                                        data-toggle="modal" data-target="#ModalViewUsuarios">
                                                        <i class="far fa-eye"></i>
                                                    </button>

                                                    <!-- Editar -->
                                                    <button type="button" class="btn btn-success"
                                                        onclick="CargarDatosUsuarioActualiza(
                                                        '<?php echo ($usuario['id_usuario']); ?>',
                                                        '<?php echo ($usuario['nombres']); ?>',
                                                        '<?php echo ($usuario['email']); ?>',
                                                        '<?php echo ($usuario['id_rol']); ?>')"
                                                        data-toggle="modal" data-target="#ModalUpdateUsuarios">
                                                        <i class="far fa-edit"></i>
                                                    </button>

                                                    <!-- Eliminar -->
                                                    <button type="button" class="btn btn-danger"
                                                        onclick="ConfirmarEliminarUsuario(
                                                        '<?php echo ($usuario['id_usuario']); ?>')"
                                                        data-toggle="modal" data-target="#ModalDeleteUsuario">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </center>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No hay usuarios registrados.</td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Crear Usuario -->
    <div class="modal fade" id="ModalCreateUsuarios" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #2196F3;">
                    <h5 class="btn btn-danger">Agregar Usuario</h5>
                    <button type="button" class="btn btn-rosado" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <!-- Nombres -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="nombres" class="form-control" placeholder="Ingrese el nombre" required>
                        </div>

                        <!-- Email -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email" class="form-control" placeholder="Ingrese el email" required>
                        </div>

                        <!-- Contraseña -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" id="password_user" class="form-control" placeholder="Ingrese la contraseña" required>
                        </div>

                        <!-- Repetir Contraseña -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" id="password_repeat" class="form-control" placeholder="Repita la contraseña" required>
                        </div>

                        <!-- ID Rol -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                            </div>
                            <select id="id_rol" class="form-control" required>
                                <option value="">Seleccione un rol</option>
                                <?php foreach ($roles as $rol) { ?>
                                    <option value="<?php echo ($rol['id_rol']); ?>">
                                        <?php echo ($rol['rol']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn_create">Guardar Usuario</button>
                </div>
                <div id="respuesta"></div>
            </div>
        </div>
    </div>

    <!-- Modal Actualizar Usuario -->
    <div class="modal fade" id="ModalUpdateUsuarios" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title">Actualizar Usuario</h5>
                    <button type="button" class="btn btn-verde" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <input type="hidden" id="id_usuario_update">

                        <!-- Nombres -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="nombres_update" class="form-control" placeholder="Ingrese el nombre" required>
                        </div>

                        <!-- Email -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" id="email_update" class="form-control" placeholder="Ingrese el email" required>
                        </div>

                        <!-- Rol -->
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                            </div>
                            <select id="id_rol_update" class="form-control" required>
                                <option value="">Seleccione un rol</option>
                                <?php foreach ($roles as $rol) { ?>
                                    <option value="<?php echo ($rol['id_rol']); ?>">
                                        <?php echo ($rol['rol']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="btn_update">Actualizar Usuario</button>
                </div>
                <div id="respuesta_update"></div>
            </div>
        </div>
    </div>

  <!-- Modal Ver Detalles del Usuario -->
<div class="modal fade" id="ModalViewUsuarios" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title">Detalles del Usuario</h5>
                <button type="button" class="btn btn-celeste" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="box-body">
                    <!-- ID Usuario -->
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        </div>
                        <input type="text" id="id_usuario_view" class="form-control" placeholder="ID Usuario" readonly style="background-color:#f5f5f5;">
                    </div>

                    <!-- Nombres -->
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" id="nombres_view" class="form-control" placeholder="Nombre del usuario" readonly style="background-color:#f5f5f5;">
                    </div>

                    <!-- Email -->
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                        <input type="email" id="email_view" class="form-control" placeholder="Correo del usuario" readonly style="background-color:#f5f5f5;">
                    </div>

                    <!-- Rol -->
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                        </div>                        <select id="rol_view" class="form-control" disabled>
                            <option value="">Seleccione un rol</option>
                            <?php foreach ($roles as $rol) { ?>
                                <option value="<?php echo ($rol['id_rol']); ?>">
                                    <?php echo ($rol['rol']); ?></option>
                            <?php } ?>
                        </select>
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


    <!-- Modal Eliminar Usuario -->
    <div class="modal fade" id="ModalDeleteUsuario" tabindex="-1" role="dialog" aria-labelledby="modalDeleteLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title" id="modalDeleteLabel">
                        <i class=""></i> Eliminar Usuario
                    </h5>
                    <button type="button" class="btn btn-rojo" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        <i class="fas fa-exclamation-triangle text-danger"></i>
                        ¿Estás seguro que deseas eliminar este usuario?
                    </p>
                    <input type="hidden" id="id_usuario_delete">
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btn_delete">
                        <i class=""></i> Eliminar
                    </button>
                </div>
                <div id="respuesta_delete"></div>
            </div>
        </div>
    </div>

</div>
<?php include('../../../layout/footer.php'); ?>

<!-- SCRIPTS UNIFICADOS -->
<script>
    // Cargar datos en formulario de edición
    function CargarDatosUsuarioActualiza(id_usuario, nombres, email, id_rol) {
        $('#id_usuario_update').val(id_usuario);
        $('#nombres_update').val(nombres);
        $('#email_update').val(email);
        $('#id_rol_update').val(id_rol);
    }

    // Mostrar datos en modal de Ver Detalles
    function VerDetalleUsuario(id_usuario, nombres, email, rol) {
        $('#id_usuario_view').val(id_usuario);
        $('#nombres_view').val(nombres);
        $('#email_view').val(email);
        $('#rol_view').val(rol);
    }

    // Pasar ID al modal de confirmación para eliminar
    function ConfirmarEliminarUsuario(id_usuario) {
        $('#id_usuario_delete').val(id_usuario);
    }

    $(document).ready(function () {
        // Crear Usuario
        $('#btn_create').click(function () {
            var nombres = $('#nombres').val();
            var email = $('#email').val();
            var password_user = $('#password_user').val();
            var password_repeat = $('#password_repeat').val();
            var id_rol = $('#id_rol').val();
            var url = "../../../app/controllers/usuarios/create.php";

            $.get(url, {
                nombres: nombres,
                email: email,
                password_user: password_user,
                password_repeat: password_repeat,
                id_rol: id_rol
            }, function (datos) {
                $('#respuesta').html(datos);
            });
        });

        // Actualizar Usuario
        $('#btn_update').click(function () {
            var id_usuario = $('#id_usuario_update').val();
            var nombres = $('#nombres_update').val();
            var email = $('#email_update').val();
            var id_rol = $('#id_rol_update').val();
            var url = "../../../app/controllers/usuarios/update_usuarios.php";

            $.post(url, {
                id_usuario: id_usuario,
                nombres: nombres,
                email: email,
                id_rol: id_rol
            }, function (datos) {
                $('#respuesta_update').html(datos);
                location.reload();
            });
        });

        // Eliminar Usuario
        $('#btn_delete').click(function () {
            var id_usuario = $('#id_usuario_delete').val();
            var url = "../../../app/controllers/usuarios/delete_usuario.php";

            $.post(url, { id_usuario: id_usuario }, function (datos) {
                $('#respuesta_delete').html(datos);
                setTimeout(() => location.reload(), 1000); 
            });
        });
    });
</script>
