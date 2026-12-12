<?php
include("../bd.php");
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
session_write_close();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('ID de usuario no válido.');
}

try {
    $conexion->beginTransaction();
    $cuenta = $conexion->prepare('SELECT personal_id FROM usuarios WHERE id = ? FOR UPDATE');
    $cuenta->execute([$id]);
    $personalId = $cuenta->fetchColumn();
    if ($personalId === false) {
        $conexion->rollBack();
        http_response_code(404);
        exit('El usuario ya no existe.');
    }

    $desasignar = $conexion->prepare('UPDATE personal SET fabrica_id = NULL WHERE id = ?');
    $desasignar->execute([$personalId]);

    $eliminar = $conexion->prepare('DELETE FROM usuarios WHERE id = ?');
    $eliminar->execute([$id]);
    $conexion->commit();
} catch (Throwable $error) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    error_log('ALMACEN: no se pudo eliminar el usuario. Código ' . $error->getCode());
    http_response_code(500);
    exit('No se pudo eliminar el usuario.');
}

header('Location: ../listaUsuarios.php?eliminado=usuario', true, 303);
exit();
