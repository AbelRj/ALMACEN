<?php
require __DIR__ . '/../bd.php';
require __DIR__ . '/codigoUnico.php';

if (!isset($_POST['agregar'])) {
    exit();
}

function errorAltaHerramienta(string $mensaje, int $estado = 422): never
{
    if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
        http_response_code($estado);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['mensaje' => $mensaje], JSON_THROW_ON_ERROR);
        exit();
    }

    session_start();
    $_SESSION['error_alta_herramienta'] = $mensaje;
    header('Location: ../formularioHerramienta.php', true, 303);
    exit();
}

$cantidad = filter_var($_POST['cantidadH'] ?? 1, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 200],
]);
$codigos = $_POST['codigosH'] ?? [$_POST['codigoH'] ?? ''];
if ($cantidad === false || !is_array($codigos) || !array_is_list($codigos) || count($codigos) !== $cantidad) {
    errorAltaHerramienta('Ingresa una cantidad de 1 a 200 y revisa los campos de código.');
}

$codigosUsados = [];
foreach ($codigos as &$codigo) {
    if (!is_string($codigo) || mb_strlen($codigo) > 250) {
        errorAltaHerramienta('Cada código debe tener hasta 250 caracteres.');
    }

    $codigo = trim($codigo);
    if ($codigo === '') {
        $codigo = null;
        continue;
    }
    $codigoComparacion = mb_strtoupper($codigo);
    if (isset($codigosUsados[$codigoComparacion])) {
        errorAltaHerramienta('Cada herramienta del lote debe tener un código diferente.');
    }
    $codigosUsados[$codigoComparacion] = true;
}
unset($codigo);

$nombre = strtoupper(trim($_POST['nombreH'] ?? ''));
$descripcion = trim($_POST['descripcionH'] ?? '');
$estado = $_POST['estadoH'] ?? '';
if ($nombre === '' || $descripcion === '' || !in_array($estado, ['bueno', 'malo'], true)) {
    errorAltaHerramienta('Completa el nombre, la descripción y el estado.');
}

$buscarFabrica = $conexion->prepare('SELECT id FROM fabricas WHERE nombre_fabrica = :nombre');
$buscarFabrica->execute(['nombre' => $_POST['fabricaH'] ?? '']);
$idFabrica = $buscarFabrica->fetchColumn();
if ($idFabrica === false) {
    errorAltaHerramienta('Selecciona una fábrica disponible.');
}

try {
    $mensaje = conBloqueoCodigos($conexion, function () use ($conexion, $codigos, $nombre, $descripcion, $estado, $idFabrica): ?string {
        $conexion->beginTransaction();
        try {
            $insertar = $conexion->prepare("
                INSERT INTO herramientas (nombre_herramienta, descripcion, codigo, estado, id_fabrica)
                VALUES (:nombre, :descripcion, :codigo, :estado, :fabrica)
            ");
            foreach ($codigos as $codigo) {
                if (codigoHerramientaEnUso($conexion, $codigo)) {
                    $conexion->rollBack();
                    return 'Este código ya está en uso.';
                }
                $insertar->execute([
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'codigo' => $codigo,
                    'estado' => $estado,
                    'fabrica' => $idFabrica,
                ]);
            }
            $conexion->commit();
            return null;
        } catch (Throwable $error) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $error;
        }
    });
} catch (PDOException $error) {
    error_log('No se pudo registrar el lote de herramientas. SQLSTATE: ' . $error->getCode());
    errorAltaHerramienta('No se pudo guardar el lote de herramientas.', 500);
}

if ($mensaje !== null) {
    errorAltaHerramienta($mensaje);
}

header('Location: ../listaHerramientas.php?guardado=ok&tipo=herramienta', true, 303);
exit();
