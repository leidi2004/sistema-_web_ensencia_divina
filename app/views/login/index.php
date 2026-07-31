<?php
session_start();
include('../../config.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — EsenciaDivina</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Jost:wght@300;400;500&display=swap">
<link rel="stylesheet" href="<?php echo $URL; ?>/public/templates/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">

<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #060e1c;
    font-family: 'Jost', sans-serif;
    padding: 1.5rem;
  }

  .login-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: 400px;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6);
    border: 0.5px solid #1e3a5f;
    background: #0a1628;
  }

  /* ── Cabecera decorativa ── */
  .login-top {
    background: #0d1f3c;
    padding: 2rem 2rem 1.5rem;
    text-align: center;
    border-bottom: 0.5px solid #1e3a5f;
  }

  .decor-stars {
    font-size: 11px;
    color: #1e3a5f;
    letter-spacing: 6px;
    display: block;
    margin-bottom: 0.5rem;
  }

  .brand-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 30px;
    font-weight: 300;
    color: #e8f4ff;
    letter-spacing: 0.03em;
    line-height: 1;
    margin-bottom: 5px;
  }

  .brand-name em {
    font-style: italic;
    color: #60a5fa;
  }

  .brand-sub {
    font-size: 10px;
    letter-spacing: 0.22em;
    color: #4a7ab5;
    text-transform: uppercase;
    font-weight: 400;
  }

  /* ── Cuerpo ── */
  .login-body {
    padding: 2rem 2rem 1.75rem;
  }

  .login-heading {
    font-size: 13px;
    color: #4a7ab5;
    margin-bottom: 1.5rem;
    font-weight: 300;
    text-align: center;
  }

  /* ── Alertas ── */
  .alert {
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    margin-bottom: 1.25rem;
    line-height: 1.5;
  }

  .alert-danger {
    background: #0d2140;
    border: 0.5px solid #1e4a7a;
    color: #60a5fa;
  }

  .alert-success {
    background: #0d2a1f;
    border: 0.5px solid #1e5a40;
    color: #4ade80;
  }

  /* ── Campos ── */
  .field-wrap {
    margin-bottom: 1rem;
    position: relative;
  }

  .field-label {
    display: block;
    font-size: 10px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #4a7ab5;
    margin-bottom: 6px;
    font-weight: 500;
  }

  .field-icon {
    position: absolute;
    bottom: 11px;
    left: 13px;
    font-size: 14px;
    color: #2563eb;
    pointer-events: none;
  }

  .field-input {
    width: 100%;
    background: #0d1f3c;
    border: 0.5px solid #1e3a5f;
    border-radius: 10px;
    padding: 11px 14px 11px 38px;
    font-family: 'Jost', sans-serif;
    font-size: 14px;
    font-weight: 300;
    color: #e8f4ff;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    appearance: none;
    -webkit-appearance: none;
  }

  .field-input::placeholder { color: #2a4a6e; }

  .field-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    background: #0f2545;
  }

  /* ── Botón ── */
  .btn-submit {
    width: 100%;
    background: #1d4ed8;
    border: none;
    border-radius: 10px;
    padding: 12px;
    color: #e8f4ff;
    font-family: 'Jost', sans-serif;
    font-size: 12px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    font-weight: 500;
    cursor: pointer;
    margin-top: 0.4rem;
    transition: background 0.2s, transform 0.12s;
  }

  .btn-submit:hover  { background: #2563eb; }
  .btn-submit:active { transform: scale(0.99); }

  /* ── Separador ── */
  .divider {
    width: 100%;
    height: 0.5px;
    background: #1e3a5f;
    margin: 1.4rem 0 1.1rem;
  }

  /* ── Links ── */
  .login-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: center;
  }

  .login-links a {
    font-size: 12.5px;
    color: #60a5fa;
    text-decoration: none;
    font-weight: 400;
    transition: opacity 0.15s;
  }

  .login-links a:hover { opacity: 0.75; }

  .register-prompt {
    font-size: 12.5px;
    color: #4a7ab5;
    text-align: center;
  }
</style>
</head>
<body>

<div class="login-card">

<div class="login-top">
    <img src="<?php echo $URL; ?>/public/images/logo-redondo_esenciadivina.png" alt="Esencia Divina" style="width:85px;height:85px;object-fit:contain;margin-bottom:10px;">
    <p class="brand-name"><em>Esencia</em>Divina</p>
    <p class="brand-sub">Portal de acceso</p>
</div>

  <div class="login-body">

    <p class="login-heading">Ingrese sus credenciales para continuar</p>

    <?php if (isset($_SESSION['error_login'])): ?>
    <div class="alert alert-danger">
      <?php echo htmlspecialchars($_SESSION['error_login'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['error_login']); ?>
    </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_acceso'])): ?>
    <div class="alert alert-danger">
      <?php echo htmlspecialchars($_SESSION['error_acceso'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['error_acceso']); ?>
    </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_registro'])): ?>
    <div class="alert alert-success">
      <?php echo $_SESSION['success_registro']; unset($_SESSION['success_registro']); ?>
    </div>
    <?php endif; ?>

    <form action="<?php echo $URL; ?>/app/controllers/login/login.php" method="post" autocomplete="on">

      <div class="field-wrap">
        <label class="field-label" for="email_user">Correo electrónico</label>
        <i class="fas fa-envelope field-icon"></i>
        <input
          class="field-input"
          type="email"
          id="email_user"
          name="email_user"
          placeholder="correo@ejemplo.com"
          required
          autocomplete="email"
        >
      </div>

      <div class="field-wrap">
        <label class="field-label" for="password_user">Contraseña</label>
        <i class="fas fa-lock field-icon"></i>
        <input
          class="field-input"
          type="password"
          id="password_user"
          name="password_user"
          placeholder="••••••••"
          required
          autocomplete="current-password"
        >
      </div>

      <button type="submit" class="btn-submit">Iniciar sesión</button>

    </form>

    <div class="divider"></div>

    <div class="login-links">
      <a href="../../views/recuperar_contraseña.php">¿Olvidaste tu contraseña?</a>
      <p class="register-prompt">¿No tienes cuenta? <a href="../../controllers/registrarse/registrar.php">Regístrate aquí</a></p>
    </div>

  </div>
</div>

</body>
</html>