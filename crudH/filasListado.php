<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
session_start();

header('Cache-Control: no-store');
if (!sesionVigente($conexion)) {
    http_response_code(401);
    exit();
}
if (isset($_GET['fabrica']) && !is_string($_GET['fabrica'])) {
    http_response_code(400);
    exit();
}
session_write_close();

require __DIR__ . '/leer.php';
header('Content-Type: text/html; charset=UTF-8');
include __DIR__ . '/../templates/filasHerramientas.php';
