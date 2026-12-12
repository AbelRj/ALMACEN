<?php
header('Content-Type: text/html; charset=UTF-8');
include("proceso_restablecer.php"); ?>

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
  <link rel="stylesheet" href="css/restablecer.css?v=<?= filemtime(__DIR__ . '/css/restablecer.css') ?>">
</head>

<body class="bg-light">

  <div class="container-fluid reset-wrapper d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow reset-card mx-2">
      <img src="img/logo.png" alt="" class="p-5">

      <form autocomplete="off" id="recoveryForm" method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Correo Electrónico</label>
          <input type="email" autocomplete="off" class="form-control" id="email" name="email">
        </div>
        <button type="submit" class="btn btn-light recovery-submit w-100">Restablecer contraseña</button>
        <p id="recoveryStatus" class="mt-3 mb-0 text-center" role="status" hidden>
          <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
          Enviando correo&hellip;
        </p>
      </form>

      <a href="login.php" class="btn btn-outline-secondary recovery-back w-100 mt-2">Volver al inicio de sesión</a>
    </div>
  </div>

  <!-- MODAL DE CONFIRMACIÓN DE EXITO Y DE ERROR -->
  <?php include("modal/modalRestablecer.php"); ?>
  
  <script src="js/bootstrap.bundle.min.js"></script>
  <script>
    const recoveryForm = document.getElementById('recoveryForm');
    const recoveryButton = recoveryForm.querySelector('button[type="submit"]');
    const recoveryStatus = document.getElementById('recoveryStatus');

    recoveryForm.addEventListener('submit', (event) => {
      event.preventDefault();
      if (recoveryButton.disabled) return;

      recoveryButton.disabled = true;
      recoveryStatus.hidden = false;
      requestAnimationFrame(() => {
        requestAnimationFrame(() => recoveryForm.submit());
      });
    });

    window.addEventListener('pageshow', () => {
      recoveryButton.disabled = false;
      recoveryStatus.hidden = true;
    });
  </script>
</body>
</html>