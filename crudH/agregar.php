<?php
require __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
session_write_close();
require __DIR__ . '/codigoUnico.php';
require __DIR__ . '/fotos.php';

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

$tallas = $_POST['tallasH'] ?? array_fill(0, $cantidad, '');
if (!is_array($tallas) || !array_is_list($tallas) || count($tallas) !== $cantidad) {
    errorAltaHerramienta('Revisa los campos de talla de cada unidad.');
}
foreach ($tallas as $indice => $talla) {
    if (!is_string($talla) || mb_strlen($talla) > 30) {
        errorAltaHerramienta('La talla debe tener hasta 30 caracteres.');
    }
    $talla = mb_strtoupper(trim($talla));
    if (mb_strlen($talla) > 30) {
        errorAltaHerramienta('La talla debe tener hasta 30 caracteres.');
    }
    $tallas[$indice] = $talla === '' ? null : $talla;
}

$codigosUsados = [];
foreach ($codigos as $indice => &$codigo) {
    if (!is_string($codigo) || mb_strlen($codigo) > 250) {
        errorAltaHerramienta('Cada código debe tener hasta 250 caracteres.');
    }

    $codigo = trim($codigo);
    if ($codigo === '') {
        $codigo = null;
        continue;
    }
    if ($tallas[$indice] !== null) {
        errorAltaHerramienta('La unidad ' . ($indice + 1) . ' puede tener código o talla, pero no ambos.');
    }
    $codigoComparacion = mb_strtoupper($codigo);
    if (isset($codigosUsados[$codigoComparacion])) {
        errorAltaHerramienta('Cada herramienta del lote debe tener un código diferente.');
    }
    $codigosUsados[$codigoComparacion] = true;
}
unset($codigo);

$nombre = mb_strtoupper(trim($_POST['nombreH'] ?? ''));
$descripcion = trim($_POST['descripcionH'] ?? '');
$estado = $_POST['estadoH'] ?? '';
$marca = $_POST['marcaH'] ?? '';
if (!is_string($marca) || mb_strlen(trim($marca)) > 100) {
    errorAltaHerramienta('La marca debe tener hasta 100 caracteres.');
}
$marca = trim($marca);
$marca = $marca === '' ? null : $marca;
$modelo = $_POST['modeloH'] ?? '';
if (!is_string($modelo) || mb_strlen(trim($modelo)) > 100) {
    errorAltaHerramienta('El modelo debe tener hasta 100 caracteres.');
}
$modelo = trim($modelo);
$modelo = $modelo === '' ? null : $modelo;
if ($nombre === '' || $descripcion === '' || !in_array($estado, ['operativa', 'inoperativa'], true)) {
    errorAltaHerramienta('Completa el nombre, la descripción y el estado.');
}

$buscarFabrica = $conexion->prepare('SELECT id FROM fabricas WHERE nombre_fabrica = :nombre');
$buscarFabrica->execute(['nombre' => $_POST['fabricaH'] ?? '']);
$idFabrica = $buscarFabrica->fetchColumn();
if ($idFabrica === false) {
    errorAltaHerramienta('Selecciona una fábrica disponible.');
}

try {
    $foto = leerFotoHerramienta($_FILES['fotoH'] ?? null);
} catch (InvalidArgumentException $error) {
    errorAltaHerramienta($error->getMessage());
}

try {
    $mensaje = conBloqueoCodigos($conexion, function () use ($conexion, $codigos, $tallas, $nombre, $descripcion, $marca, $modelo, $estado, $idFabrica, $foto): ?string {
        $conexion->beginTransaction();
        try {
            $fotoId = $foto === null ? null : insertarFotoHerramienta($conexion, $foto);
            $insertar = $conexion->prepare("
                INSERT INTO herramientas (nombre_herramienta, descripcion, marca, modelo, codigo, talla, estado, id_fabrica, foto_id)
                VALUES (:nombre, :descripcion, :marca, :modelo, :codigo, :talla, :estado, :fabrica, :foto)
            ");
            foreach ($codigos as $indice => $codigo) {
                if (codigoHerramientaEnUso($conexion, $codigo)) {
                    $conexion->rollBack();
                    return 'Este código ya está en uso.';
                }
                $insertar->execute([
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'marca' => $marca,
                    'modelo' => $modelo,
                    'codigo' => $codigo,
                    'talla' => $tallas[$indice],
                    'estado' => $estado,
                    'fabrica' => $idFabrica,
                    'foto' => $fotoId,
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
