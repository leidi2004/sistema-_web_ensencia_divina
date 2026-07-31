<?php
session_start();
include('../../config.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registro</title>

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome -->
<link rel="stylesheet" href="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
<!-- icheck bootstrap -->
<link rel="stylesheet" href="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<!-- Theme style -->
<link rel="stylesheet" href="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/dist/css/adminlte.min.css">
</head>
<body class="hold-transition register-page">
<div class="register-box">

    <!-- MENSAJE DE ERROR -->
    <?php if (isset($_SESSION['error_registro'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        <?php echo $_SESSION['error_registro']; unset($_SESSION['error_registro']); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <!-- MENSAJE DE ÉXITO -->
    <?php if (isset($_SESSION['success_registro'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-check-circle mr-2"></i>
        <?php echo $_SESSION['success_registro']; unset($_SESSION['success_registro']); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <div class="card card-outline card-primary">
    <div class="card-header text-center">
        <center><img src="<?php echo $URL; ?>/public/images/login.jpeg" width="120px" alt="Natural Wellness"></center>
        <a href="<?php echo $URL; ?>" class="h1"><b>Escencia</b>Divina</a>
    </div>
    <div class="card-body">
        <p class="h3 text-center">Crear Cuenta</p>
        <p class="login-box-msg">Regístrate para comenzar tu experiencia</p>

        <!-- CORRECCIÓN: Acción del formulario apunta al controlador correcto -->
        <form action="../../controllers/login/register.php" method="post" id="registerForm">
        
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="nombres" id="nombres" placeholder="Nombres *" required maxlength="255">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="text" class="form-control" name="apellidos" id="apellidos" placeholder="Apellidos *" required maxlength="255">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user"></span>
                </div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="email" class="form-control" name="email" id="email" placeholder="Correo Electrónico *" required maxlength="255">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="tel" class="form-control" name="telefono" id="telefono" placeholder="Teléfono" maxlength="20">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-phone"></span>
                </div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="text" class="form-control" name="direccion" id="direccion" placeholder="Dirección" maxlength="255">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-map-marker-alt"></span>
                </div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="password" class="form-control" name="password_user" id="password" placeholder="Contraseña *" required minlength="6" maxlength="100">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>
        <small class="form-text text-muted mb-2">Mínimo 6 caracteres</small>

        <div class="input-group mb-3">
            <input type="password" class="form-control" name="password_confirm" id="password_confirm" placeholder="Confirmar Contraseña *" required minlength="6" maxlength="100">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="terminos" required>
                <label class="custom-control-label" for="terminos">
                    Acepto los <a href="#" data-toggle="modal" data-target="#modalTerminos">términos y condiciones</a>
                </label>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus mr-2"></i>Registrarse
                </button>
            </div>
        </div>
        </form>

        <div class="mt-3 text-center">
            <a href="<?php echo $URL; ?>/app/views/login/" class="text-center">
                <i class="fas fa-sign-in-alt mr-1"></i>Ya tengo una cuenta
            </a>
        </div>
    </div>
    </div>
</div>

<!-- Modal Términos y Condiciones -->
<div class="modal fade" id="modalTerminos" tabindex="-1" role="dialog" aria-labelledby="modalTerminosLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTerminosLabel">Términos y Condiciones</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h6>1. Aceptación de los términos</h6>
        <p>Al registrarte en Natural Wellness, aceptas estos términos y condiciones.</p>
        
        <h6>2. Privacidad de datos</h6>
        <p>Tus datos personales serán protegidos según nuestra política de privacidad.</p>
        
        <h6>3. Uso de la plataforma</h6>
        <p>Te comprometes a usar la plataforma de manera responsable y legal.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>

<script>
// Validación del formulario
document.getElementById('registerForm').addEventListener('submit', function(e) {
    var password = document.getElementById('password').value;
    var password_confirm = document.getElementById('password_confirm').value;
    var email = document.getElementById('email').value;
    var terminos = document.getElementById('terminos').checked;
    
    if (!terminos) {
        e.preventDefault();
        alert('Debes aceptar los términos y condiciones');
        return false;
    }
    
    if (password !== password_confirm) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        document.getElementById('password_confirm').focus();
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres');
        document.getElementById('password').focus();
        return false;
    }
    
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Por favor ingresa un correo electrónico válido');
        document.getElementById('email').focus();
        return false;
    }
    
    var btn = this.querySelector('button[type="submit"]');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Registrando...';
    btn.disabled = true;
});

// Validación en tiempo real de contraseñas
document.getElementById('password_confirm').addEventListener('input', function() {
    var password = document.getElementById('password').value;
    var password_confirm = this.value;
    
    if (password_confirm && password !== password_confirm) {
        this.setCustomValidity('Las contraseñas no coinciden');
        this.classList.add('is-invalid');
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
        if (password_confirm) {
            this.classList.add('is-valid');
        }
    }
});
</script>
</body>
</html>