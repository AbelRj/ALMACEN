<?php
include("../bd.php");
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
session_write_close();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Verificar si tiene herramientas asociadas
    $stmtH = $conexion->prepare("SELECT COUNT(*) FROM herramientas WHERE id_fabrica = :id");
    $stmtH->execute([':id' => $id]);
    if ($stmtH->fetchColumn() > 0) {
        header("Location: ../listaFabricas.php?error=herramientas");
        exit();
    }

    // Verificar si tiene personal asociado
    $stmtU = $conexion->prepare("SELECT COUNT(*) FROM personal WHERE fabrica_id = :id");
    $stmtU->execute([':id' => $id]);
    if ($stmtU->fetchColumn() > 0) {
        header("Location: ../listaFabricas.php?error=usuarios");
        exit();
    }

    try {
        $sentencia = $conexion->prepare("DELETE FROM fabricas WHERE id = :id");
        $sentencia->bindParam(':id', $id);
        $sentencia->execute();

        header("Location: ../listaFabricas.php?eliminado=fabrica");
        exit();
    } catch (PDOException $e) {
        echo "Error inesperado: " . $e->getMessage();
    }
} else {
    echo "ID no proporcionado.";
}
