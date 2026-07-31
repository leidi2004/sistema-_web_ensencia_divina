<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR']);

include('../../../layout/sesion.php');
include('../../../layout/parte1.php');
include('../../../app/controllers/roles/listado_de_roles.php');
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Listado de Roles</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card card-danger">
                <div class="card-header" style="background-color: #ff6b81;">
                    <h3 class="card-title">Roles registrados</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Rol</th>
                                <th>Fecha creación</th>
                                <th>Fecha actualización</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $rol) { ?>
                            <tr>
                                <td><?php echo $rol['id_rol']; ?></td>
                                <td><?php echo $rol['rol']; ?></td>
                                <td><?php echo $rol['fyh_creacion']; ?></td>
                                <td><?php echo $rol['fyh_actualizacion']; ?></td>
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


