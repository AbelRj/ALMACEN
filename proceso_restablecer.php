<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include("bd.php");
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$error = '';
$success = '';

if ($_POST) {
  $email = trim($_POST['email']);

  if (empty($email)) {
    $error = 'Debe ingresar un correo electrónico.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Debe ingresar un correo electrónico válido.';
  } else {
    $sql = "SELECT u.id FROM usuarios u JOIN personal p ON p.id = u.personal_id WHERE p.email = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(1, $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
      $token = bin2hex(random_bytes(50));
      $sql = "UPDATE usuarios SET token_reset = ? WHERE id = ?";
      $stmt = $conexion->prepare($sql);
      $stmt->bindParam(1, $token);
      $stmt->bindValue(2, $user['id'], PDO::PARAM_INT);
      $stmt->execute();

      $mail = new PHPMailer(true);
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'abel.250.96@gmail.com';
      $mail->Password = 'ooxd dpjx bqhz badq';
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;
      $mail->Timeout = 10;
      $mail->getSMTPInstance()->Timelimit = 10;

      $mail->setFrom('tu_correo@gmail.com', 'El´enMoll');
      $mail->addAddress($email);
      $mail->isHTML(true);
      $mail->CharSet = 'UTF-8';
      $mail->Subject = 'Restablecimiento de contraseña';

      $correoBody = file_get_contents('correo.php');
      $correoBody = str_replace('{{token}}', $token, $correoBody);
      $mail->Body = $correoBody;

      try {
        $mail->addEmbeddedImage(__DIR__ . '/img/logo-correo.png', 'logo-elenmoll', 'logo-correo.png');
        $mail->send();
        $success = 'Correo de restablecimiento enviado.';
      } catch (Exception $exception) {
        $error = 'No se pudo enviar el correo de restablecimiento. Inténtalo de nuevo en unos minutos.';
      }
    } else {
      $error = 'No se encontró ninguna cuenta asociada a este correo.';
    }
  }
}
?>
