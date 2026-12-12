<?php
header('Content-Type: text/html; charset=UTF-8');
session_start(); // ¡ESTO ES NECESARIO!
$mostrarInicioSesion = false;
if (isset($_SESSION['usuario'])) {
  require_once __DIR__ . '/bd.php';
  require_once __DIR__ . '/sesion.php';
  if (!sesionVigente($conexion)) {
    $_SESSION = ['error_login' => 'Tu sesión terminó. Vuelve a iniciar sesión.'];
    session_regenerate_id(true);
  }
}
if (isset($_SESSION['usuario']) && $_SESSION['usuario'] !== null) {
  $mostrarInicioSesion = !empty($_SESSION['mostrar_inicio_sesion']);
  unset($_SESSION['mostrar_inicio_sesion']);
  if (!$mostrarInicioSesion) {
    header("Location: index.php");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EL´ENMOLL</title>
  <link rel="icon" href="img/ellenmoll-transparente.ico" type="image/x-icon" sizes="32x32 192x192">
  <link rel="apple-touch-icon" href="img/ellenmoll-icono-180.png?v=2" sizes="180x180">
  <link rel="manifest" href="manifest.webmanifest?v=2">
 <link href="css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="css/bootstrap-icons.css">
  <link rel="stylesheet" href="css/login.css?v=<?= filemtime(__DIR__ . '/css/login.css') ?>">
</head>

<body class="bg-light">

  <?php if (!$mostrarInicioSesion): ?>
  <div class="container-fluid login-wrapper d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow login-card mx-2">
      <img src="img/logo.png" alt="" class="p-5">

      <?php
        $errorLogin   = $_SESSION["error_login"]   ?? null;
        $errorTipo    = $_SESSION["error_tipo"]    ?? null;
        $loginUsuario = $_SESSION["login_usuario"] ?? '';
        unset($_SESSION["error_login"], $_SESSION["error_tipo"], $_SESSION["login_usuario"]);
      ?>

      <form autocomplete="off" method="POST" action="procesarSesion.php">
        <div class="mb-3">
          <label for="usuario" class="form-label">Usuario</label>
          <input type="text" autocomplete="off" class="form-control <?= $errorTipo === 'usuario' ? 'is-invalid' : '' ?>"
                 id="usuario" name="usuario" required
                 value="<?= htmlspecialchars($loginUsuario) ?>">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <div class="input-group">
            <input type="password" class="form-control <?= $errorTipo ? 'is-invalid' : '' ?>"
                   id="password" name="password" required autocomplete="off">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
              <i class="bi bi-eye" id="icono-ojo"></i>
            </button>
          </div>
          <?php if ($errorLogin): ?>
            <div class="alert alert-danger mt-2 py-2" role="alert">
              <?= htmlspecialchars($errorLogin) ?>
            </div>
          <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-light login-submit w-100">Entrar</button>
      </form>

      <a href="restablecer.php" class="mt-2 d-block text-decoration-none">¿Se olvidó su contraseña?</a>
    </div>
  </div>
  
  <?php else: ?>
  <div id="loginProgress" class="login-progress">
    <div class="d-flex align-items-center gap-3 rounded bg-white shadow px-4 py-3">
      <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
      <span role="status">Iniciando sesión&hellip;</span>
      <noscript><a href="index.php">Continuar</a></noscript>
    </div>
  </div>

  <?php endif; ?>

  <script src="js/login.js?v=<?= filemtime(__DIR__ . '/js/login.js') ?>"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>