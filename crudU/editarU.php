<?php
include("../bd.php");
require __DIR__ . '/correoUnico.php';
require_once __DIR__ . '/../crudH/fotos.php';

$nombreyA = strtolower(trim($_POST['nombreyapellidoU']));
$fechaU = $_POST['fechaU'];
$nombreU = trim($_POST['nombreU']);
$passwordPlano = $_POST['passwordU'];
if (preg_match('/[\s\p{Z}]/u', $passwordPlano)) {
    responderErrorUsuario('espacios', $_GET['id'] ?? null);
}

if (!empty($passwordPlano)) {
    // Si el usuario escribió una nueva contraseña
    $passwordU = password_hash($passwordPlano, PASSWORD_DEFAULT);
} else {
    // Si el input está vacío, mantenemos la contraseña actual
    $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE id = :id");
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $passwordU = $stmt->fetchColumn();
}

$emailU = trim($_POST['emailU'] ?? '');
$rolU = $_POST['rolU'];
$fabricaId = filter_var($_POST['fabricaU'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($fabricaId === false) {
    responderErrorUsuario('fabrica', $_GET['id'] ?? null);
}

// Buscar ID de la fábrica
$buscarFabrica = $conexion->prepare("SELECT id FROM fabricas WHERE id = :id");
$buscarFabrica->bindValue(':id', $fabricaId, PDO::PARAM_INT);
$buscarFabrica->execute();
$fabricaRow = $buscarFabrica->fetch(PDO::FETCH_ASSOC);
if (!$fabricaRow) {
    responderErrorUsuario('fabrica', $_GET['id'] ?? null);
}
$idFabrica = $fabricaRow['id'];

// Comprobamos que venga el botón 'editar' y el parámetro 'id' por GET
if (isset($_POST['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $contacto = leerContactoUsuario($_POST, $id);
    $asignarContacto = '';
    foreach (array_keys($contacto) as $columna) {
        $asignarContacto .= ", $columna = :$columna";
    }
    try {
        $foto = leerFotoHerramienta($_FILES['fotoU'] ?? null);
    } catch (InvalidArgumentException $error) {
        responderErrorUsuario('foto', $id, $error->getMessage());
    }
    $quitarFoto = $foto === null && ($_POST['quitarFoto'] ?? '') === '1';
    $asignarFoto = match (true) {
        $foto !== null => ', foto_mime = :foto_mime, foto_contenido = :foto_contenido',
        $quitarFoto => ', foto_mime = NULL, foto_contenido = NULL',
        default => '',
    };

    $sentencia = $conexion->prepare("UPDATE usuarios SET nombre_apellido = :nombreyA, fecha_nacimiento = :fecha_nacimiento, 
    nombre_usuario = :nombre_usuario, password = :password, email = :email, rol = :rol, fabrica_id = :fabrica_id$asignarFoto$asignarContacto WHERE id = :id");
    $sentencia->bindParam(':nombreyA', $nombreyA);
    $sentencia->bindParam(':fecha_nacimiento', $fechaU);
    $sentencia->bindParam(':nombre_usuario', $nombreU);
    $sentencia->bindParam(':password', $passwordU);
    $sentencia->bindParam(':email', $emailU);
    $sentencia->bindParam(':rol', $rolU);
    $sentencia->bindParam(':fabrica_id', $idFabrica);
    $sentencia->bindParam(':id', $id);
    if ($foto !== null) {
        $sentencia->bindValue(':foto_mime', $foto['mime']);
        $sentencia->bindValue(':foto_contenido', $foto['contenido'], PDO::PARAM_LOB);
    }
    foreach ($contacto as $columna => $valor) {
        $sentencia->bindValue(':' . $columna, $valor);
    }
    $errorCorreo = guardarUsuarioUnico($conexion, $sentencia, $emailU, $nombreU, $id);
    if ($errorCorreo !== null) {
        responderErrorUsuario($errorCorreo, $id);
    }

    // Redirigir luego de editar
    header("Location: ../listaUsuarios.php?editado=ok&tipo=usuario");
    exit();
}
