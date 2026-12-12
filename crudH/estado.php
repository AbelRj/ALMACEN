<?php
session_start();
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

function responderEstadoHerramienta(array $respuesta, int $estado = 200): never
{
    http_response_code($estado);
    echo json_encode($respuesta, JSON_THROW_ON_ERROR);
    exit();
}

$rol = $_SESSION['rol'] ?? '';
$token = $_SESSION['csrf_estado_herramienta'] ?? '';
if (empty($_SESSION['usuario']) || !in_array($rol, ['administrador', 'supervisor'], true)) {
    responderEstadoHerramienta(['mensaje' => 'Acceso restringido.'], 403);
}
require __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
if (!sesionVigente($conexion)) {
    responderEstadoHerramienta(['mensaje' => 'Tu sesión terminó. Vuelve a iniciar sesión.'], 403);
}
$fabrica = (int) ($_SESSION['fabrica_id'] ?? 0);
session_write_close();

$metodo = $_SERVER['REQUEST_METHOD'];
if (!in_array($metodo, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    responderEstadoHerramienta(['mensaje' => 'Método no permitido.'], 405);
}
$id = filter_var(($metodo === 'GET' ? $_GET : $_POST)['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    responderEstadoHerramienta(['mensaje' => 'Herramienta no válida.'], 422);
}

if ($metodo === 'GET') {
    if ($rol !== 'administrador') {
        responderEstadoHerramienta(['mensaje' => 'Acceso restringido.'], 403);
    }

    $consulta = $conexion->prepare('SELECT estado_anterior, estado_nuevo, fecha_utc FROM historial_estado_herramientas WHERE herramienta_id = :id ORDER BY id DESC');
    $consulta->execute(['id' => $id]);
    $cambios = $consulta->fetchAll(PDO::FETCH_ASSOC);
    $utc = new DateTimeZone('UTC');
    $santiago = new DateTimeZone('America/Santiago');
    $fallas = 0;
    foreach ($cambios as &$cambio) {
        $fecha = new DateTimeImmutable($cambio['fecha_utc'], $utc);
        $cambio['fecha'] = $fecha->setTimezone($santiago)->format('d-m-Y H:i:s');
        unset($cambio['fecha_utc']);
        if ($cambio['estado_nuevo'] === 'inoperativa') {
            $fallas++;
        }
    }
    unset($cambio);
    responderEstadoHerramienta(['fallas' => $fallas, 'cambios' => $cambios]);
}

$tokenEnviado = $_POST['csrf'] ?? '';
if ($token === '' || !is_string($tokenEnviado) || !hash_equals($token, $tokenEnviado)) {
    responderEstadoHerramienta(['mensaje' => 'Recarga la página y vuelve a intentarlo.'], 403);
}
$estado = $_POST['estado'] ?? '';
if (!in_array($estado, ['operativa', 'inoperativa'], true)) {
    responderEstadoHerramienta(['mensaje' => 'Selecciona un estado válido.'], 422);
}

try {
    $conexion->beginTransaction();
    $consulta = $conexion->prepare('SELECT id_fabrica, estado FROM herramientas WHERE id = :id FOR UPDATE');
    $consulta->execute(['id' => $id]);
    $herramienta = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$herramienta) {
        $conexion->rollBack();
        responderEstadoHerramienta(['mensaje' => 'La herramienta ya no está disponible.'], 404);
    }
    if ($rol === 'supervisor' && ($fabrica < 1 || (int) $herramienta['id_fabrica'] !== $fabrica)) {
        $conexion->rollBack();
        responderEstadoHerramienta(['mensaje' => 'Solo puedes cambiar herramientas de tu fábrica.'], 403);
    }
    if ($herramienta['estado'] !== $estado) {
        $actualizar = $conexion->prepare('UPDATE herramientas SET estado = :estado WHERE id = :id');
        $actualizar->execute(['estado' => $estado, 'id' => $id]);
    }
    $conexion->commit();
    responderEstadoHerramienta(['estado' => $estado]);
} catch (PDOException $error) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    error_log('No se pudo cambiar el estado de una herramienta. SQLSTATE: ' . $error->getCode());
    responderEstadoHerramienta(['mensaje' => 'No se pudo guardar el estado.'], 500);
}
