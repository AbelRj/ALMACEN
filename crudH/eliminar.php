<?php
session_start();
include("../bd.php");
$usuarioEliminador = $_SESSION['usuario'] ?? 'desconocido';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['motivo'])) {
    $id = $_POST['id'];
    $motivo = trim($_POST['motivo']);

    $conexion->beginTransaction();
    try {
        // Obtener los datos antes de eliminar
        $stmt = $conexion->prepare("SELECT * FROM herramientas WHERE id = :id FOR UPDATE");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $herramienta = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($herramienta) {
            // Obtener el nombre de la fábrica para guardarlo directamente
            $stmtFabrica = $conexion->prepare("SELECT nombre_fabrica FROM fabricas WHERE id = :id");
            $stmtFabrica->execute([':id' => $herramienta['id_fabrica']]);
            $nombreFabrica = $stmtFabrica->fetchColumn() ?: '---';

            // Insertar en la tabla de eliminados
            $stmtInsert = $conexion->prepare("
                INSERT INTO eliminados_herramientas
                (nombre_herramienta, descripcion, codigo, talla, fabrica, estado, motivo, fecha_eliminacion, eliminado_por, foto_id)
                VALUES (:nombre, :descripcion, :codigo, :talla, :fabrica, :estado, :motivo, NOW(), :eliminado_por, :foto_id)
            ");
            $stmtInsert->execute([
                ':nombre' => $herramienta['nombre_herramienta'],
                ':descripcion' => $herramienta['descripcion'],
                ':codigo' => $herramienta['codigo'],
                ':talla' => $herramienta['talla'],
                ':fabrica' => $nombreFabrica,
                ':estado' => $herramienta['estado'],
                ':motivo' => $motivo,
                ':eliminado_por' => $usuarioEliminador,
                ':foto_id' => $herramienta['foto_id']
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
