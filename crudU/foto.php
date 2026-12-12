<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'administrador') {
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
$consulta = $conexion->prepare('SELECT p.foto_mime, p.foto_contenido FROM usuarios u JOIN personal p ON p.id = u.personal_id WHERE u.id = :id AND p.foto_contenido IS NOT NULL');
$consulta->execute(['id' => $id]);
$foto = $consulta->fetch(PDO::FETCH_ASSOC);
if (!$foto || !in_array($foto['foto_mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit();
}

header('Content-Type: ' . $foto['foto_mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
echo $foto['foto_contenido'];
