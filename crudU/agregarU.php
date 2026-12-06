<?php
include("../bd.php");
require __DIR__ . '/correoUnico.php';
require_once __DIR__ . '/../crudH/fotos.php';
/* AGREGAR USUARIO */

if (isset($_POST['agregar'])) {
    $nombreyA = strtolower(trim($_POST['nombreyapellidoU']));
    $fechaU = $_POST['fechaU'];
    $nombreU = trim($_POST['nombreU']);
    $passwordPlano = $_POST['passwordU'];
    if (preg_match('/[\s\p{Z}]/u', $passwordPlano)) {
        responderErrorUsuario('espacios');
    }
    $passwordU = password_hash($passwordPlano, PASSWORD_DEFAULT);
    $emailU = trim($_POST['emailU'] ?? '');
    $contacto = leerContactoUsuario($_POST);
    $rolU = $_POST['rolU'];
    $fabricaId = filter_var($_POST['fabricaU'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($fabricaId === false) {
        responderErrorUsuario('fabrica');
    }

    // Comprobar que la fábrica seleccionada todavía existe.
    $stmt = $conexion->prepare("SELECT id FROM fabricas WHERE id = :id");
    $stmt->bindValue(':id', $fabricaId, PDO::PARAM_INT);
    $stmt->execute();
    $fabrica = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fabrica) {
        $id_fabrica = $fabrica['id'];

        try {
            $foto = leerFotoHerramienta($_FILES['fotoU'] ?? null);
        } catch (InvalidArgumentException $error) {
            responderErrorUsuario('foto', null, $error->getMessage());
        }

        // Insertar usuario
        $insert = $conexion->prepare("
            INSERT INTO usuarios (nombre_apellido, fecha_nacimiento, nombre_usuario, password, email, rol, fabrica_id, foto_mime, foto_contenido, telefono, redes_sociales)
            VALUES (:nombre_apellido, :fecha_nacimiento, :nombre_usuario, :password, :email, :rol, :fabrica_id, :foto_mime, :foto_contenido, :telefono, :redes_sociales)
        ");
        $insert->bindParam(':nombre_apellido', $nombreyA);
        $insert->bindParam(':fecha_nacimiento', $fechaU);
        $insert->bindParam(':nombre_usuario', $nombreU);
        $insert->bindParam(':password', $passwordU);
        $insert->bindParam(':email', $emailU);
        $insert->bindParam(':rol', $rolU);
        $insert->bindParam(':fabrica_id', $id_fabrica);
        $insert->bindValue(':foto_mime', $foto['mime'] ?? null);
        $insert->bindValue(':foto_contenido', $foto['contenido'] ?? null, $foto === null ? PDO::PARAM_NULL : PDO::PARAM_LOB);
        $insert->bindValue(':telefono', $contacto['telefono'] ?? null);
        $insert->bindValue(':redes_sociales', $contacto['redes_sociales'] ?? null);
        $errorCorreo = guardarUsuarioUnico($conexion, $insert, $emailU, $nombreU);
        if ($errorCorreo !== null) {
            responderErrorUsuario($errorCorreo);
        }

        header("Location: ../listaUsuarios.php?guardado=ok&tipo=usuario");
        exit();
    } else {
        responderErrorUsuario('fabrica');
    }
}
