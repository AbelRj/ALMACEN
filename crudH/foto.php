<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    http_response_code(403);
    exit();
}

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(404);
    exit();
}

require __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
if (!sesionVigente($conexion)) {
    http_response_code(403);
    exit();
}
session_write_close();
$consulta = $conexion->prepare('SELECT mime, contenido FROM fotos_herramientas WHERE id = :id');
$consulta->execute(['id' => $id]);
$foto = $consulta->fetch(PDO::FETCH_ASSOC);
if (!$foto) {
    http_response_code(404);
    exit();
}

header('Content-Type: ' . $foto['mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
echo $foto['contenido'];
