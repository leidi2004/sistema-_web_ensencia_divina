<?php

if (!isset($URL)) {
    require_once __DIR__ . '/../app/config.php';
}

require_once __DIR__ . '/../app/helpers/permisos.php';

exigirRoles(['ADMINISTRADOR', 'VENDEDOR']);

$rolActual = rolActual();
$esAdministrador = esAdministrador();
$esVendedor = esVendedor();

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistema de Ventas</title>

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">

<!-- Theme style -->
<link rel="stylesheet" href="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/dist/css/adminlte.min.css">

<!-- Librería SweetAlert2 -->
<script src="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/sweetalert2/sweetalert2.all.min.js"></script>

<!-- jQuery -->
<script src="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>

<!-- Tema Esencia Divina -->
<style>
:root {
    --navy-fondo: #0b1320;
    --navy-panel: #101b2d;
    --navy-activo: #1d3a63;
    --azul-acento: #4a8fe0;
    --dorado: #c9a24b;
    --texto-claro: #e8edf5;
    --texto-tenue: #9fb0c8;
    --borde-sutil: rgba(255, 255, 255, 0.08);
}

body {
    background-color: #f3f6fb;
}

/* =========================
   SIDEBAR
========================= */
.main-sidebar,
.fondo-celeste {
    background-color: var(--navy-panel) !important;
}

.fondo-celeste .nav-link,
.fondo-celeste .nav-icon {
    color: var(--texto-claro) !important;
}

.fondo-celeste .nav-link:hover {
    background-color: var(--navy-activo) !important;
}

.fondo-celeste .nav-link.active {
    background-color: var(--navy-activo) !important;
    border-left: 3px solid var(--azul-acento);
}

.fondo-celeste .nav-treeview .nav-link {
    color: var(--texto-tenue) !important;
}

/* =========================
   LOGO DEL PANEL
========================= */
.brand-link.logo-panel {
    width: 100%;
    min-height: 125px;
    padding: 12px 10px !important;
    display: flex !important;
    justify-content: center;
    align-items: center;
    background-color: var(--navy-fondo) !important;
    border-bottom: 1px solid var(--borde-sutil) !important;
    overflow: hidden;
    text-decoration: none;
}

.brand-link.logo-panel:hover {
    background-color: #0d1828 !important;
}

.logo-esencia {
    display: block;
    width: auto !important;
    height: auto !important;
    max-width: 185px !important;
    max-height: 100px !important;
    object-fit: contain !important;
    object-position: center !important;
    margin: 0 auto !important;
    float: none !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    opacity: 1 !important;
}

/* =========================
   PANEL DEL USUARIO
========================= */
.user-panel {
    border-bottom: 1px solid var(--borde-sutil) !important;
}

.user-panel .info a {
    color: var(--texto-claro) !important;
}

/* =========================
   NAVBAR SUPERIOR
========================= */
.main-header.navbar {
    background-color: #ffffff !important;
    border-bottom: 1px solid #e2e8f2;
}

/* =========================
   BOTONES GENERALES
========================= */
.btn-primary {
    background-color: var(--azul-acento) !important;
    border-color: var(--azul-acento) !important;
}

.btn-primary:hover {
    background-color: var(--navy-activo) !important;
    border-color: var(--navy-activo) !important;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 767.98px) {
    .brand-link.logo-panel {
        min-height: 105px;
        padding: 10px !important;
    }

    .logo-esencia {
        max-width: 155px !important;
        max-height: 82px !important;
    }
}
</style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php if (isset($_SESSION['error_acceso'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'warning',
        title: 'Acceso restringido',
        text: <?php echo json_encode($_SESSION['error_acceso'], JSON_UNESCAPED_UNICODE); ?>,
        confirmButtonColor: '#4a8fe0'
    });
});
</script>
<?php unset($_SESSION['error_acceso']); endif; ?>

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link"
               data-widget="pushmenu"
               href="#"
               role="button"
               aria-label="Abrir o cerrar menú">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-custom fondo-celeste elevation-4">

    <!-- Logo completo, sin texto adicional y sin recorte circular -->
    <a href="<?php echo $URL; ?>/app/views/dashboard"
       class="brand-link logo-panel">

        <img
            src="<?php echo $URL; ?>/public/images/logo-redondo_esenciadivina.png"
            alt="Logo Esencia Divina"
            class="logo-esencia">
    </a>

    <div class="sidebar">

        <!-- Usuario -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <img
                    src="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/dist/img/icono.jpeg"
                    class="img-circle elevation-2"
                    alt="Imagen del usuario">
            </div>

            <div class="info">
                <a style="display:block;">
                    <?php
                    echo isset($_SESSION['sesion_nombres'])
                        ? htmlspecialchars(ucwords(strtolower($_SESSION['sesion_nombres'])), ENT_QUOTES, 'UTF-8')
                        : 'Usuario';
                    ?>
                </a>
                <small style="display:block; color:#9fb0c8; margin-top:2px;">
                    <?php echo htmlspecialchars($rolActual, ENT_QUOTES, 'UTF-8'); ?>
                </small>
            </div>
        </div>

        <!-- Menú -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                <li class="nav-item">
                    <a href="<?php echo $URL; ?>/app/views/dashboard"
                       class="nav-link">

                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $URL; ?>/app/views/productos/index_productos.php"
                       class="nav-link">

                        <i class="fas fa-box-open nav-icon"></i>
                        <p>Productos</p>
                    </a>
                </li>

                <li class="nav-item menu-open">
                    <a href="#" class="nav-link">
                        <i class="fas fa-shopping-cart nav-icon"></i>

                        <p>
                            Ventas
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="<?php echo $URL; ?>/app/views/venta"
                               class="nav-link">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Ventas</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?php echo $URL; ?>/app/views/detalle_venta"
                               class="nav-link">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Detalle de Ventas</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $URL; ?>/app/views/clientes"
                       class="nav-link">

                        <i class="fas fa-address-book nav-icon"></i>
                        <p>Clientes</p>
                    </a>
                </li>

                <?php if ($esAdministrador): ?>
                <li class="nav-item menu-open">
                    <a href="#" class="nav-link">
                        <i class="fas fa-users nav-icon"></i>

                        <p>
                            Usuarios
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="<?php echo $URL; ?>/app/views/usuarios"
                               class="nav-link">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Usuarios</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?php echo $URL; ?>/app/views/roles"
                               class="nav-link">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Roles</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $URL; ?>/app/views/reporte"
                       class="nav-link">

                        <i class="fas fa-chart-line nav-icon"></i>
                        <p>Reportes</p>
                    </a>
                </li>

                <?php endif; ?>

                <li class="nav-item">
                    <a href="<?php echo $URL; ?>/app/controllers/login/logout.php"
                       class="nav-link">

                        <i class="fas fa-sign-out-alt nav-icon"></i>
                        <p>Cerrar Sesión</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->

    </div>
    <!-- /.sidebar -->

</aside>