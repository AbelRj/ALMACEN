<?php
header('Content-Type: text/html; charset=UTF-8');
include("proceso_reset.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cambiar Contraseña | El´enMoll</title>
  <link rel="icon" href="img/ellenmoll-transparente.ico" type="image/x-icon" sizes="32x32 192x192">
  <link rel="apple-touch-icon" href="img/ellenmoll-icono-180.png?v=2" sizes="180x180">
  <link rel="manifest" href="manifest.webmanifest?v=2">
 <link href="css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="css/bootstrap-icons.css">
  <link rel="stylesheet" href="css/restablecer.css?v=<?= filemtime(__DIR__ . '/css/restablecer.css') ?>">

</head>

<body class="bg-light">

  <div class="container-fluid reset-wrapper d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow reset-card mx-2">
      <img src="img/logo.png" alt="Logo" class="p-5">
      <form method="POST" autocomplete="off">
        <div class="mb-3">
          <label for="newPassword" class="form-label">Nueva contraseña</label>
          <div class="input-group">
            <input type="password" class="form-control" id="newPassword" name="newPassword" autocomplete="off" aria-describedby="requisitosNuevaClave">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
              <i class="bi bi-eye" id="icono-ojo"></i>
            </button>
          </div>
          <div id="requisitosNuevaClave" class="form-text">Usa al menos una mayúscula, una minúscula y un número. Puedes usar símbolos. Evita los espacios.</div>
        </div>
        <button type="submit" class="btn btn-light recovery-submit w-100">Cambiar Contraseña</button>
      </form>
      <button type="button" class="btn btn-outline-secondary recovery-back w-100 mt-2" id="cancelarCambioClave">
        Cancelar
      </button>
      <p id="avisoCancelarCambio" class="form-text text-center mb-0" role="status"></p>
    </div>
  </div>

  <!-- MODAL DE CONFIRMACIÓN DE EXITO Y DE ERROR -->
  <?php include("modal/modalReset.php"); ?>

  <!-- Ojo para mostrar/ocultar contraseña -->
  <script>
    const btnEye = document.getElementById('togglePassword'),
      pass = document.getElementById('newPassword'),
      icon = document.getElementById('icono-ojo');

    document.getElementById('cancelarCambioClave').addEventListener('click', () => {
      pass.value = '';
      window.close();
      window.setTimeout(() => {
        document.getElementById('avisoCancelarCambio').textContent = 'Puedes cerrar esta pestaña.';
      }, 150);
    });

    btnEye.addEventListener('click', () => {
      pass.type = pass.type === 'password' ? 'text' : 'password';
      icon.classList.toggle('bi-eye');
      icon.classList.toggle('bi-eye-slash');
    });
  </script>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>