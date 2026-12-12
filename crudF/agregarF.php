<?php
require __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
session_write_close();
require __DIR__ . '/nombreUnico.php';

if (isset($_POST['agregar'])) {
    $nombreF = mb_strtoupper(trim($_POST['nombreF'] ?? ''));
    $lugarF = mb_strtolower($_POST['lugarF']);


    if ($nombreF !== '' && !empty($lugarF)) {
        $insertar = $conexion->prepare("
            INSERT INTO fabricas (nombre_fabrica, lugar)
            VALUES (:nombre, :lugar)
        ");
        $insertar->bindParam(':nombre', $nombreF);
        $insertar->bindParam(':lugar', $lugarF);
        $mensaje = guardarFabricaUnica($conexion, $insertar, $nombreF);
        if ($mensaje !== null) {
            volverAlFormularioFabrica($mensaje);
        }

        header("Location: ../listaFabricas.php?guardado=ok&tipo=fabrica");
        exit();
    } else {
        echo "<script>alert('Por favor, complete todos los campos'); window.history.back();</script>";
    }
}
