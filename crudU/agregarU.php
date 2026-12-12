<?php
include("../bd.php");
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
if (($_SESSION['rol'] ?? '') !== 'administrador') {
    http_response_code(403);
    exit('Acceso denegado.');
}
session_write_close();
require __DIR__ . '/correoUnico.php';
require_once __DIR__ . '/../crudH/fotos.php';
/* AGREGAR USUARIO */

if (isset($_POST['agregar'])) {
    $personalId = null;
    if (($_POST['personal_id'] ?? '') !== '') {
        $personalId = filter_input(INPUT_POST, 'personal_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$personalId) {
            responderErrorUsuario('personal');
        }
    }

    $nombreyA = mb_strtolower(trim($_POST['nombreyapellidoU'] ?? ''));
    $fechaU = $_POST['fechaU'] ?? '';
    $nombreU = trim($_POST['nombreU']);
    $passwordPlano = $_POST['passwordU'] ?? '';
    if (!is_string($passwordPlano)) {
        responderErrorUsuario('requisitosClave');
    }
    if (preg_match('/[\s\p{Z}]/u', $passwordPlano)) {
        responderErrorUsuario('espacios');
    }
    if (!cumpleRequisitosClaveUsuario($passwordPlano)) {
        responderErrorUsuario('requisitosClave');
    }
    $passwordU = password_hash($passwordPlano, PASSWORD_DEFAULT);
    $emailU = trim($_POST['emailU'] ?? '');
    $contacto = leerContactoUsuario($_POST);
    $cargo = leerCargoPersonal($_POST['cargoU'] ?? null);
    if ($personalId !== null && $nombreU === '') {
        responderErrorUsuario('personal', null, 'Completa el nombre de usuario.');
    }
    $id_fabrica = leerFabricaUsuario($_POST['fabricaU'] ?? '', $conexion);

    if ($personalId !== null) {
        $buscar = $conexion->prepare('SELECT email FROM personal WHERE id = ?');
        $buscar->execute([$personalId]);
        $correoFicha = $buscar->fetchColumn();
        if ($correoFicha === false) {
            responderErrorUsuario('personal');
        }
        $emailU = trim($correoFicha ?? '');
        if (!filter_var($emailU, FILTER_VALIDATE_EMAIL)) {
            responderErrorUsuario('personalCorreo');
        }

        $vincular = static function () use ($conexion, $personalId, $correoFicha, $id_fabrica, $nombreU, $passwordU, $cargo): void {
            $conexion->beginTransaction();
            try {
                $ficha = $conexion->prepare('SELECT email FROM personal WHERE id = ? FOR UPDATE');
                $ficha->execute([$personalId]);
                $cuentaExistente = $conexion->prepare('SELECT 1 FROM usuarios WHERE personal_id = ?');
                $cuentaExistente->execute([$personalId]);
                if ($ficha->fetchColumn() !== $correoFicha || $cuentaExistente->fetchColumn() !== false) {
                    throw new DomainException('personal');
                }
                $cuenta = $conexion->prepare('INSERT INTO usuarios (personal_id, nombre_usuario, password) VALUES (?, ?, ?)');
                $cuenta->execute([$personalId, $nombreU, $passwordU]);
                $asignar = $conexion->prepare('UPDATE personal SET fabrica_id = ?, cargo = ? WHERE id = ?');
                $asignar->execute([$id_fabrica, $cargo, $personalId]);
                $conexion->commit();
            } catch (Throwable $error) {
                $conexion->rollBack();
                throw $error;
            }
        };

        try {
            $error = guardarUsuarioUnico($conexion, $vincular, $emailU, $nombreU);
        } catch (DomainException) {
            responderErrorUsuario('personal');
        }
        if ($error !== null) {
            responderErrorUsuario($error);
        }
        header('Location: ../listaUsuarios.php?guardado=ok&tipo=usuario', true, 303);
        exit();
    }

    try {
        $foto = leerFotoHerramienta($_FILES['fotoU'] ?? null);
    } catch (InvalidArgumentException $error) {
        responderErrorUsuario('foto', null, $error->getMessage());
    }

    $guardar = static function () use ($conexion, $nombreyA, $fechaU, $nombreU, $passwordU, $emailU, $id_fabrica, $foto, $contacto, $cargo): void {
        $conexion->beginTransaction();
        try {
            $persona = $conexion->prepare("
                INSERT INTO personal (nombre_apellido, fecha_nacimiento, email, fabrica_id, foto_mime, foto_contenido, telefono, redes_sociales, cargo)
                VALUES (:nombre, :fecha, :email, :fabrica, :mime, :foto, :telefono, :redes, :cargo)
            ");
            $persona->bindValue(':nombre', $nombreyA);
            $persona->bindValue(':fecha', $fechaU === '' ? null : $fechaU);
            $persona->bindValue(':email', $emailU);
            $persona->bindValue(':fabrica', $id_fabrica, $id_fabrica === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $persona->bindValue(':mime', $foto['mime'] ?? null);
            $persona->bindValue(':foto', $foto['contenido'] ?? null, $foto === null ? PDO::PARAM_NULL : PDO::PARAM_LOB);
            $persona->bindValue(':telefono', $contacto['telefono'] ?? null);
            $persona->bindValue(':redes', $contacto['redes_sociales'] ?? null);
            $persona->bindValue(':cargo', $cargo);
            $persona->execute();
            $cuenta = $conexion->prepare('INSERT INTO usuarios (personal_id, nombre_usuario, password) VALUES (?, ?, ?)');
            $cuenta->execute([(int) $conexion->lastInsertId(), $nombreU, $passwordU]);
            $conexion->commit();
        } catch (Throwable $error) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $error;
        }
    };
    $errorCorreo = guardarUsuarioUnico($conexion, $guardar, $emailU, $nombreU);
    if ($errorCorreo !== null) {
        responderErrorUsuario($errorCorreo);
    }

    header("Location: ../listaUsuarios.php?guardado=ok&tipo=usuario");
    exit();
}
