<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit();
}
$token = $_POST['csrf_editar_envio'] ?? null;
if (($_SESSION['rol'] ?? '') !== 'administrador' || !is_string($token)
    || !isset($_SESSION['csrf_editar_envio']) || !hash_equals($_SESSION['csrf_editar_envio'], $token)) {
    http_response_code(403);
    exit('Acceso denegado.');
}

$opciones = ['options' => ['min_range' => 1]];
$id = filter_input(INPUT_POST, 'envio_id', FILTER_VALIDATE_INT, $opciones);
$herramientaId = filter_input(INPUT_POST, 'id_herramienta', FILTER_VALIDATE_INT, $opciones);
$destinoId = filter_input(INPUT_POST, 'destino_id', FILTER_VALIDATE_INT, $opciones);
if (!$id || !$herramientaId) {
    http_response_code(400);
    exit('Envío no válido.');
}
$volver = "../movimientos.php?id=$herramientaId&envio=$id";

$destino = $conexion->prepare('SELECT nombre_fabrica FROM fabricas WHERE id = ?');
$destino->execute([$destinoId ?: 0]);
$tipo = mb_strtolower(trim($destino->fetchColumn() ?: ''));
if (in_array($tipo, ['', 'sin asignacion', 'sin asignación'], true)) {
    header("Location: $volver&error=sin_destino", true, 303);
    exit();
}
$esExterno = $tipo === 'persona externa';
$nombre = $_POST['enviado_a'] ?? '';
$persona = $esExterno && is_string($nombre) ? trim($nombre) : '';
if ($esExterno && ($persona === '' || mb_strlen($persona) > 250)) {
    header("Location: $volver&error=persona_externa_vacia", true, 303);
    exit();
}

try {
    $conexion->beginTransaction();
    $consulta = $conexion->prepare("SELECT origen FROM movimientos WHERE id = ? AND herramienta_id = ? AND proceso = 'pendiente' FOR UPDATE");
    $consulta->execute([$id, $herramientaId]);
    $origen = $consulta->fetchColumn();
    if ($origen === false) {
        $conexion->rollBack();
        http_response_code(409);
        exit('El envío ya no está pendiente.');
    }
    if ((int) $origen === $destinoId && !$esExterno) {
        $conexion->rollBack();
        header("Location: $volver&error=destino_igual", true, 303);
        exit();
    }

    $actualizar = $conexion->prepare('UPDATE movimientos SET destino = ?, persona_destino = ? WHERE id = ?');
    $actualizar->execute([$destinoId, $persona, $id]);
    $conexion->commit();
} catch (Throwable $error) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    error_log('ALMACEN: error al editar destino. Código ' . $error->getCode());
    http_response_code(500);
    exit('No se pudo guardar el destino.');
}

header('Location: ../listaHerramientas.php?editado=ok&tipo=destino_envio', true, 303);
exit();
