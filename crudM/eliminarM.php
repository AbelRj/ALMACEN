<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit();
}

$token = $_POST['csrf_cancelar_envio'] ?? null;
$rol = $_SESSION['rol'] ?? '';
$fabricaId = (int) ($_SESSION['fabrica_id'] ?? 0);
if (!is_string($token) || !isset($_SESSION['csrf_cancelar_envio'])
    || !hash_equals($_SESSION['csrf_cancelar_envio'], $token)
    || ($rol !== 'administrador' && ($rol !== 'supervisor' || $fabricaId < 1))) {
    http_response_code(403);
    exit('Acceso denegado.');
}
session_write_close();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('Identificador de envío no válido.');
}

$sql = "DELETE FROM movimientos WHERE id = ? AND proceso = 'pendiente'";
$parametros = [$id];
if ($rol === 'supervisor') {
    $sql .= ' AND destino = ?';
    $parametros[] = $fabricaId;
}
$sentencia = $conexion->prepare($sql);
$sentencia->execute($parametros);
if ($sentencia->rowCount() !== 1) {
    http_response_code(404);
    exit('El envío pendiente ya no está disponible.');
}

header('Location: ../proceso_envio.php', true, 303);
exit();
