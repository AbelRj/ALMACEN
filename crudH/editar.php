<?php
require __DIR__ . '/../bd.php';
require __DIR__ . '/codigoUnico.php';

$nombre = strtoupper(trim($_POST['nombreH'] ?? ''));
$descripcion = trim($_POST['descripcionH'] ?? '');
$codigo = trim($_POST['codigoH'] ?? '');
$codigo = $codigo === '' ? null : $codigo;
$estado = $_POST['estadoH'] ?? '';

// Comprobamos que venga el botón 'editar' y el parámetro 'id' por GET
if (isset($_POST['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($nombre === '' || $descripcion === '' || !in_array($estado, ['bueno', 'malo'], true)) {
        session_start();
        $_SESSION['error_alta_herramienta'] = 'Faltan datos por completar. Por favor, revisa todos los campos.';
        header('Location: ../formularioHerramienta.php?' . http_build_query(['id' => $id]), true, 303);
        exit();
    }

    $sentencia = $conexion->prepare("UPDATE herramientas SET nombre_herramienta = :nombre, descripcion = :descripcion, codigo = :codigo, estado = :estado WHERE id = :id");
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':descripcion', $descripcion);
    $sentencia->bindParam(':codigo', $codigo);
    $sentencia->bindParam(':estado', $estado);
    $sentencia->bindParam(':id', $id);
    $mensaje = conBloqueoCodigos($conexion, function () use ($conexion, $sentencia, $codigo, $id): ?string {
        if (codigoHerramientaEnUso($conexion, $codigo, $id)) {
            return 'Este código ya está en uso.';
        }
        return $sentencia->execute() ? null : 'No se pudo guardar la herramienta.';
    });
    if ($mensaje !== null) {
        if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['mensaje' => $mensaje], JSON_THROW_ON_ERROR);
            exit();
        }
        session_start();
        $_SESSION['error_alta_herramienta'] = $mensaje;
        header('Location: ../formularioHerramienta.php?' . http_build_query(['id' => $id]), true, 303);
        exit();
    }

    // Redirigir luego de editar
    header("Location: ../listaHerramientas.php?editado=ok&tipo=herramienta");


    exit();
}
