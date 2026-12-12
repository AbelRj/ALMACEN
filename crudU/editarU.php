<?php
include("../bd.php");
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
if (($_SESSION['rol'] ?? '') !== 'administrador') {
    http_response_code(403);
    exit('Acceso denegado.');
}
require __DIR__ . '/correoUnico.php';
require_once __DIR__ . '/../crudH/fotos.php';

$nombreyA = mb_strtolower(trim($_POST['nombreyapellidoU']));
$fechaU = $_POST['fechaU'];
$nombreU = trim($_POST['nombreU']);
$passwordU = null;
$passwordPlano = $_POST['passwordU'] ?? '';
if (!is_string($passwordPlano)) {
    responderErrorUsuario('requisitosClave', $_GET['id'] ?? null);
}
if (preg_match('/[\s\p{Z}]/u', $passwordPlano)) {
    responderErrorUsuario('espacios', $_GET['id'] ?? null);
}

if ($passwordPlano !== '') {
    if (!cumpleRequisitosClaveUsuario($passwordPlano)) {
        responderErrorUsuario('requisitosClave', $_GET['id'] ?? null);
    }
    // Si el usuario escribió una nueva contraseña
    $passwordU = password_hash($passwordPlano, PASSWORD_DEFAULT);
}

$emailU = trim($_POST['emailU'] ?? '');
$idFabrica = leerFabricaUsuario($_POST['fabricaU'] ?? '', $conexion, $_GET['id'] ?? null);

// Comprobamos que venga el botón 'editar' y el parámetro 'id' por GET
if (isset($_POST['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $cargo = leerCargoPersonal($_POST['cargoU'] ?? null, $id);
    $contacto = leerContactoUsuario($_POST, $id);
    $asignarContacto = '';
    foreach (array_keys($contacto) as $columna) {
        $asignarContacto .= ", p.$columna = :$columna";
    }
    try {
        $foto = leerFotoHerramienta($_FILES['fotoU'] ?? null);
    } catch (InvalidArgumentException $error) {
        responderErrorUsuario('foto', $id, $error->getMessage());
    }
    $quitarFoto = $foto === null && ($_POST['quitarFoto'] ?? '') === '1';
    $asignarFoto = match (true) {
        $foto !== null => ', p.foto_mime = :foto_mime, p.foto_contenido = :foto_contenido',
        $quitarFoto => ', p.foto_mime = NULL, p.foto_contenido = NULL',
        default => '',
    };

    $asignarClave = $passwordU === null ? '' : ', u.password = :password';
    $sentencia = $conexion->prepare("UPDATE usuarios u JOIN personal p ON p.id = u.personal_id SET p.nombre_apellido = :nombreyA, p.fecha_nacimiento = :fecha_nacimiento,
    u.nombre_usuario = :nombre_usuario$asignarClave, p.email = :email, p.cargo = :cargo, p.fabrica_id = :fabrica_id$asignarFoto$asignarContacto WHERE u.id = :id");
    $sentencia->bindParam(':nombreyA', $nombreyA);
    $sentencia->bindParam(':fecha_nacimiento', $fechaU);
    $sentencia->bindParam(':nombre_usuario', $nombreU);
    if ($passwordU !== null) {
        $sentencia->bindParam(':password', $passwordU);
    }
    $sentencia->bindParam(':email', $emailU);
    $sentencia->bindValue(':cargo', $cargo);
    $sentencia->bindValue(':fabrica_id', $idFabrica, $idFabrica === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $sentencia->bindParam(':id', $id);
    if ($foto !== null) {
        $sentencia->bindValue(':foto_mime', $foto['mime']);
        $sentencia->bindValue(':foto_contenido', $foto['contenido'], PDO::PARAM_LOB);
    }
    foreach ($contacto as $columna => $valor) {
        $sentencia->bindValue(':' . $columna, $valor);
    }
    $errorCorreo = guardarUsuarioUnico($conexion, static fn () => $sentencia->execute(), $emailU, $nombreU, $id);
    if ($errorCorreo !== null) {
        responderErrorUsuario($errorCorreo, $id);
    }

    if ((int) $id === ($_SESSION['usuario_id'] ?? 0)) {
        $_SESSION['usuario'] = $nombreU;
        if ($passwordU !== null) {
            $_SESSION['huella_clave'] = huellaClaveSesion($passwordU);
        }
    }

    // Redirigir luego de editar
    header("Location: ../listaUsuarios.php?editado=ok&tipo=usuario");
    exit();
}
