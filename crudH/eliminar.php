<?php
include("../bd.php");
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');
$usuarioEliminador = $_SESSION['usuario'] ?? 'desconocido';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['motivo'])) {
    $id = $_POST['id'];
    $motivo = is_string($_POST['motivo']) ? trim($_POST['motivo']) : '';
    $responsableId = null;
    if (($_POST['responsable_personal_id'] ?? '') !== '') {
        $responsableId = filter_input(INPUT_POST, 'responsable_personal_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$responsableId) {
            http_response_code(422);
            exit('Selecciona una persona responsable válida.');
        }
    }
    if ($motivo === '' || mb_strlen($motivo) > 250) {
        http_response_code(422);
        exit('Ingresa un motivo de hasta 250 caracteres.');
    }

    $conexion->beginTransaction();
    try {
        // Obtener los datos antes de eliminar
        $stmt = $conexion->prepare("SELECT * FROM herramientas WHERE id = :id FOR UPDATE");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $herramienta = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($herramienta) {
            $nombreResponsable = null;
            if ($responsableId !== null) {
                $responsable = $conexion->prepare("SELECT nombre_apellido FROM personal WHERE id = ? AND cargo = 'operario' FOR UPDATE");
                $responsable->execute([$responsableId]);
                $nombreResponsable = $responsable->fetchColumn();
                if ($nombreResponsable === false) {
                    $conexion->rollBack();
                    http_response_code(422);
                    exit('Selecciona a una persona con cargo de operario.');
                }
            }

            // Obtener el nombre de la fábrica para guardarlo directamente
            $stmtFabrica = $conexion->prepare("SELECT nombre_fabrica FROM fabricas WHERE id = :id");
            $stmtFabrica->execute([':id' => $herramienta['id_fabrica']]);
            $nombreFabrica = $stmtFabrica->fetchColumn() ?: '---';

            // Insertar en la tabla de eliminados
            $stmtInsert = $conexion->prepare("
                INSERT INTO eliminados_herramientas
                (nombre_herramienta, descripcion, marca, modelo, codigo, talla, fabrica, estado, motivo, fecha_eliminacion, eliminado_por, foto_id, responsable_personal_id, responsable_nombre)
                VALUES (:nombre, :descripcion, :marca, :modelo, :codigo, :talla, :fabrica, :estado, :motivo, NOW(), :eliminado_por, :foto_id, :responsable_id, :responsable_nombre)
            ");
            $stmtInsert->execute([
                ':nombre' => $herramienta['nombre_herramienta'],
                ':descripcion' => $herramienta['descripcion'],
                ':marca' => $herramienta['marca'],
                ':modelo' => $herramienta['modelo'],
                ':codigo' => $herramienta['codigo'],
                ':talla' => $herramienta['talla'],
                ':fabrica' => $nombreFabrica,
                ':estado' => $herramienta['estado'],
                ':motivo' => $motivo,
                ':eliminado_por' => $usuarioEliminador,
                ':foto_id' => $herramienta['foto_id'],
                ':responsable_id' => $responsableId,
                ':responsable_nombre' => $nombreResponsable
            ]);

            // Eliminar de herramientas
            $stmtDelete = $conexion->prepare("DELETE FROM herramientas WHERE id = :id");
            $stmtDelete->bindParam(':id', $id);
            $stmtDelete->execute();

            $conexion->commit();
            header("Location: ../listaHerramientas.php?eliminado=herramienta");
            exit();
        }
        $conexion->rollBack();
        http_response_code(404);
        echo "Herramienta no encontrada.";
    } catch (Throwable $error) {
        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }
        throw $error;
    }
} else {
    echo "Datos incompletos.";
}
