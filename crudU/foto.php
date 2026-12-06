<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'administrador') {
    http_response_code(403);
    exit();
}
session_write_close();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(404);
    exit();
}
require __DIR__ . '/../bd.php';
$consulta = $conexion->prepare('SELECT foto_mime, foto_contenido FROM usuarios WHERE id = :id AND foto_contenido IS NOT NULL');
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
