<?php
require __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
session_write_close();
require __DIR__ . '/codigoUnico.php';
require __DIR__ . '/fotos.php';

$nombre = mb_strtoupper(trim($_POST['nombreH'] ?? ''));
$descripcion = trim($_POST['descripcionH'] ?? '');
$codigo = trim($_POST['codigoH'] ?? '');
$codigo = $codigo === '' ? null : $codigo;
$estado = $_POST['estadoH'] ?? '';

// Comprobamos que venga el botón 'editar' y el parámetro 'id' por GET
if (isset($_POST['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($nombre === '' || $descripcion === '' || !in_array($estado, ['operativa', 'inoperativa'], true)) {
        session_start();
        $_SESSION['error_alta_herramienta'] = 'Faltan datos por completar. Por favor, revisa todos los campos.';
        header('Location: ../formularioHerramienta.php?' . http_build_query(['id' => $id]), true, 303);
        exit();
    }

    $editarMarca = array_key_exists('marcaH', $_POST);
    $marca = $_POST['marcaH'] ?? '';
    if (!is_string($marca) || mb_strlen(trim($marca)) > 100) {
        session_start();
        $_SESSION['error_alta_herramienta'] = 'La marca debe tener hasta 100 caracteres.';
        header('Location: ../formularioHerramienta.php?' . http_build_query(['id' => $id]), true, 303);
        exit();
    }
    $marca = trim($marca);
    $asignarMarca = $editarMarca ? ', marca = :marca' : '';

    $editarModelo = array_key_exists('modeloH', $_POST);
    $modelo = $_POST['modeloH'] ?? '';
    if (!is_string($modelo) || mb_strlen(trim($modelo)) > 100) {
        session_start();
        $_SESSION['error_alta_herramienta'] = 'El modelo debe tener hasta 100 caracteres.';
        header('Location: ../formularioHerramienta.php?' . http_build_query(['id' => $id]), true, 303);
        exit();
    }
    $modelo = trim($modelo);
    $asignarModelo = $editarModelo ? ', modelo = :modelo' : '';

    $editarTalla = array_key_exists('tallaH', $_POST);
    $talla = $_POST['tallaH'] ?? '';
    if (is_string($talla)) {
        $talla = mb_strtoupper(trim($talla));
    }
    if (!is_string($talla) || mb_strlen($talla) > 30) {
        session_start();
        $_SESSION['error_alta_herramienta'] = 'La talla debe tener hasta 30 caracteres.';
        header('Location: ../formularioHerramienta.php?' . http_build_query(['id' => $id]), true, 303);
        exit();
    }
    $talla = $talla === '' ? null : $talla;
    $asignarTalla = $editarTalla ? ', talla = :talla' : '';
    $sentencia = $conexion->prepare("UPDATE herramientas SET nombre_herramienta = :nombre, descripcion = :descripcion, codigo = :codigo, estado = :estado$asignarTalla$asignarMarca$asignarModelo WHERE id = :id");
    if ($editarTalla) {
        $sentencia->bindParam(':talla', $talla);
    }
    $sentencia->bindParam(':nombre', $nombre);
    $sentencia->bindParam(':descripcion', $descripcion);
    if ($editarMarca) {
        $sentencia->bindValue(':marca', $marca === '' ? null : $marca);
    }
    if ($editarModelo) {
        $sentencia->bindValue(':modelo', $modelo === '' ? null : $modelo);
    }
    $sentencia->bindParam(':codigo', $codigo);
    $sentencia->bindParam(':estado', $estado);
    $sentencia->bindParam(':id', $id);
    try {
        $foto = leerFotoHerramienta($_FILES['fotoH'] ?? null);
        $quitarFoto = $foto === null && ($_POST['quitarFoto'] ?? '') === '1';
        $mensaje = conBloqueoCodigos($conexion, function () use ($conexion, $sentencia, $codigo, $talla, $editarTalla, $id, $foto, $quitarFoto): ?string {
            if ($codigo !== null) {
                $tallaActual = $talla;
                if (!$editarTalla) {
                    $consulta = $conexion->prepare('SELECT talla FROM herramientas WHERE id = :id');
                    $consulta->execute(['id' => $id]);
                    $tallaActual = trim((string) $consulta->fetchColumn());
                }
                if ($tallaActual !== null && $tallaActual !== '') {
                    return 'La herramienta puede tener código o talla, pero no ambos.';
                }
            }
            if (codigoHerramientaEnUso($conexion, $codigo, $id)) {
                return 'Este código ya está en uso.';
            }
            if ($foto === null && !$quitarFoto) {
                return $sentencia->execute() ? null : 'No se pudo guardar la herramienta.';
            }

            $conexion->beginTransaction();
            try {
                $actual = $conexion->prepare('SELECT foto_id FROM herramientas WHERE id = :id FOR UPDATE');
                $actual->execute(['id' => $id]);
                $fotoAnterior = $actual->fetchColumn();
                if ($fotoAnterior === false) {
                    $conexion->rollBack();
                    return 'La herramienta ya no está disponible.';
                }

                $sentencia->execute();

                if ($foto !== null && $fotoAnterior !== null && actualizarFotoHerramientaExclusiva($conexion, (int) $fotoAnterior, $id, $foto)) {
                    $conexion->commit();
                    return null;
                }

                $fotoNueva = $foto === null ? null : insertarFotoHerramienta($conexion, $foto);
                $reemplazar = $conexion->prepare('UPDATE herramientas SET foto_id = :foto WHERE id = :id');
                $reemplazar->execute(['foto' => $fotoNueva, 'id' => $id]);
                if ($fotoAnterior !== null) {
                    borrarFotoHerramientaSinUso($conexion, (int) $fotoAnterior);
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
    } catch (InvalidArgumentException $error) {
        $mensaje = $error->getMessage();
    } catch (PDOException $error) {
        error_log('No se pudo editar la herramienta. SQLSTATE: ' . $error->getCode());
        $mensaje = 'No se pudo guardar la herramienta.';
    }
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
