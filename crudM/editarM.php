<?php
include("../bd.php");
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, '../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit();
}

$token = $_POST['csrf_envio'] ?? null;
if (!is_string($token) || !isset($_SESSION['csrf_envio']) || !hash_equals($_SESSION['csrf_envio'], $token)) {
    http_response_code(403);
    exit('La solicitud no es válida.');
}

if (isset($_POST['id'])) {
    $idMovimiento = $_POST['id'];

    // 1. Obtener los datos del movimiento
    $stmtDatos = $conexion->prepare("SELECT herramienta_id, destino FROM movimientos WHERE id = :id AND proceso = 'pendiente'");
    $stmtDatos->bindParam(':id', $idMovimiento, PDO::PARAM_INT);
    $stmtDatos->execute();
    $movimiento = $stmtDatos->fetch(PDO::FETCH_ASSOC);

    if ($movimiento && ($_SESSION['rol'] ?? '') === 'supervisor'
        && (empty($_SESSION['fabrica_id']) || (int) $_SESSION['fabrica_id'] !== (int) $movimiento['destino'])) {
        http_response_code(403);
        exit('Solo puedes aprobar envíos destinados a tu fábrica.');
    }

    if ($movimiento) {
        $herramientaId = $movimiento['herramienta_id'];
        $nuevoDestinoId = $movimiento['destino'];

        // 2. Obtener el nombre del administrador
        $usuarioAdmin = $_SESSION['nombre_apellido'] ?? 'Desconocido';

        // 3. Actualizar el movimiento (proceso + aprobado_por)
        $stmt = $conexion->prepare("
            UPDATE movimientos 
            SET proceso = 'enviado', aprobado_por = :aprobado_por 
            WHERE id = :id AND proceso = 'pendiente' AND destino = :destino
        ");
        $stmt->execute([
            ':aprobado_por' => $usuarioAdmin,
            ':destino' => $nuevoDestinoId,
            ':id' => $idMovimiento
        ]);

        if ($stmt->rowCount() !== 1) {
            header('Location: ../proceso_envio.php?envio_no_disponible=1', true, 303);
            exit();
        }

        // 4. Actualizar la fábrica actual de la herramienta
        $stmtActualizar = $conexion->prepare("
            UPDATE herramientas 
            SET id_fabrica = :nuevo_id
            WHERE id = :id
        ");
        $stmtActualizar->execute([
            ':nuevo_id' => $nuevoDestinoId,
            ':id' => $herramientaId
        ]);

        // 5. Eliminar movimientos antiguos (mantener solo los 3 últimos con proceso = 'enviado')
        $stmtIds = $conexion->prepare("
            SELECT id FROM movimientos
            WHERE herramienta_id = :herramienta_id AND proceso = 'enviado'
            ORDER BY fecha_envio DESC
            LIMIT 18446744073709551615 OFFSET 3
        ");
        $stmtIds->execute([':herramienta_id' => $herramientaId]);
        $idsAEliminar = $stmtIds->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($idsAEliminar)) {
            $placeholders = implode(',', array_fill(0, count($idsAEliminar), '?'));
            $stmtDelete = $conexion->prepare("DELETE FROM movimientos WHERE id IN ($placeholders)");
            $stmtDelete->execute($idsAEliminar);
        }

        // 6. Redirigir
        header("Location: ../proceso_envio.php?editado=ok&tipo=enviado");
        exit();
    } else {
        header('Location: ../proceso_envio.php?envio_no_disponible=1', true, 303);
        exit();
    }
} else {
    echo "ID no proporcionado.";
}
