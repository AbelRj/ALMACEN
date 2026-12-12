<?php
include("bd.php");
require_once __DIR__ . '/crudU/correoUnico.php';

$mostrarModalExito  = false;
$mostrarModalError  = false;
$mensajeError       = '';

if (isset($_GET['token']) && is_string($_GET['token']) && $_GET['token'] !== '') {
  $token = $_GET['token'];

  // ¿Existe el token?
  $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE token_reset = ?");
  $stmt->execute([$token]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$user) {
    exit("Token no válido o ya usado.");
  }

  // ¿Llegó el formulario?
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clavePlano = $_POST['newPassword'] ?? '';

    // Validación: campo vacío
    if (!is_string($clavePlano) || $clavePlano === '') {
      $mensajeError      = 'Debes introducir una nueva contraseña.';
      $mostrarModalError = true;
    } elseif (preg_match('/[\s\p{Z}]/u', $clavePlano)) {
      $mensajeError = 'La contraseña no puede contener espacios.';
      $mostrarModalError = true;
    } elseif (!cumpleRequisitosClaveUsuario($clavePlano)) {
      $mensajeError = mensajeValidacionUsuario('requisitosClave');
      $mostrarModalError = true;
    } else {
      $claveHash = password_hash($clavePlano, PASSWORD_DEFAULT);

      // Guardar y limpiar el token
      $sql = "UPDATE usuarios SET password = ?, token_reset = NULL WHERE token_reset = ?";
      $ok  = $conexion->prepare($sql)->execute([$claveHash, $token]);

      if ($ok) {
        $mostrarModalExito = true;
      } else {
        $mensajeError      = 'Error al actualizar la contraseña.';
        $mostrarModalError = true;
      }
    }
  }
} else {
  exit("Token no proporcionado.");
}
?>
