<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
session_start();

header('Cache-Control: no-store');
if (!sesionVigente($conexion)) {
    http_response_code(401);
    exit();
}

$rolEnvio = $_SESSION['rol'] ?? '';
$puedeCancelarEnvio = in_array($rolEnvio, ['administrador', 'supervisor'], true);
session_write_close();

require __DIR__ . '/leerM.php';
require_once __DIR__ . '/../crudH/etiquetaEstado.php';
header('Content-Type: text/html; charset=UTF-8');
include __DIR__ . '/../templates/filasEnvios.php';
