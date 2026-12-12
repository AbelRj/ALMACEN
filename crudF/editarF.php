<?php
require __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
session_write_close();
require __DIR__ . '/nombreUnico.php';

if (isset($_POST['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    $nombreF = mb_strtoupper(trim($_POST['nombreF'] ?? ''));

    if ($nombreF === '') {
        echo "<script>alert('Ingrese el nombre de la fábrica.'); window.history.back();</script>";
        exit();
    }
    $lugarF = mb_strtolower($_POST['lugarF']);

    // Preparar y ejecutar la actualización
    $stmt = $conexion->prepare("UPDATE fabricas SET nombre_fabrica = :nombre, lugar = :lugar WHERE id = :id");
    $stmt->bindParam(':nombre', $nombreF);
    $stmt->bindParam(':lugar', $lugarF);
    $stmt->bindParam(':id', $id);

    $mensaje = guardarFabricaUnica($conexion, $stmt, $nombreF, $id);
    if ($mensaje !== null) {
        volverAlFormularioFabrica($mensaje, $id);
    }

    header("Location: ../listaFabricas.php?editado=ok&tipo=fabrica");
    exit();
}
