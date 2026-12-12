<?php
session_start();
include("bd.php");
require_once __DIR__ . '/sesion.php';

// Redirigir si ya está logueado
if (sesionVigente($conexion)) {
  header("Location: index.php");
  exit();
}

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $usuario = $_POST["usuario"];
  $contrasenia = $_POST["password"];

  $sentencia = $conexion->prepare("
    SELECT u.id, u.nombre_usuario, u.password, p.nombre_apellido, p.cargo, p.fabrica_id
    FROM usuarios u JOIN personal p ON p.id = u.personal_id
    WHERE nombre_usuario = :usuario
      AND CAST(nombre_usuario AS BINARY) = CAST(:usuario_exacto AS BINARY)
    LIMIT 1
  ");
  $sentencia->execute(['usuario' => $usuario, 'usuario_exacto' => $usuario]);
  $user = $sentencia->fetch(PDO::FETCH_ASSOC);

  if ($user && cargoConAcceso($user["cargo"])) {
    if (password_verify($contrasenia, $user["password"])) {
      session_regenerate_id(true);
      $_SESSION = [];
      $_SESSION["usuario"] = $user["nombre_usuario"];
      $_SESSION['usuario_id'] = (int) $user['id'];
      $_SESSION['huella_clave'] = huellaClaveSesion($user['password']);
      $_SESSION["nombre_apellido"] = $user["nombre_apellido"];
      $_SESSION["rol"] = $user["cargo"];
      $_SESSION["fabrica_id"] = $user["fabrica_id"];
      $_SESSION["mostrar_inicio_sesion"] = true;
      header("Location: login.php", true, 303);
      exit();
    } else {
      $_SESSION["error_login"] = "Error en la contraseña.";
      $_SESSION["error_tipo"] = "password";
      $_SESSION["login_usuario"] = $usuario;
    }
  } else {
    $_SESSION["error_login"] = "Usuario y contraseña incorrecta.";
    $_SESSION["error_tipo"] = "usuario";
  }

  // Redirigir para evitar reenviar formulario al actualizar
  header("Location: login.php");
  exit();
}
