<?php
session_start();
include("../bd.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mover'])) {
  $herramientaId = $_POST['id_herramienta'];
  $nuevoDestinoId = $_POST['destino_id'];
  $proceso = $_POST['proceso'];
  $estadoH = $_POST['estadoH'] ?? '';
  if (!in_array($estadoH, ['operativa', 'inoperativa'], true)) {
    http_response_code(422);
    exit('Selecciona un estado válido.');
  }
  $enviadoA = $_POST['enviado_a'] ?? null;

  // Obtener el ID de fábrica actual (origen)
  $stmtOrigen = $conexion->prepare("SELECT id_fabrica FROM herramientas WHERE id = :id");
  $stmtOrigen->bindParam(':id', $herramientaId, PDO::PARAM_INT);
  $stmtOrigen->execute();
  $origenId = $stmtOrigen->fetchColumn();
  if ($origenId === false || $origenId === null) {
    http_response_code(404);
    exit('No se encontró la fábrica de origen de la herramienta.');
  }
  if (empty($nuevoDestinoId)) {
    header("Location: ../movimientos.php?id=$herramientaId&error=sin_destino");
    exit();
}
  $esMismoDestino = ($origenId == $nuevoDestinoId);
  $esOtros = false;

  // Consultar si el ID destino es "persona externa"
  $stmtOtros = $conexion->prepare("SELECT nombre_fabrica FROM fabricas WHERE id = :id");
  $stmtOtros->execute([':id' => $nuevoDestinoId]);
  $nombreDestino = strtolower($stmtOtros->fetchColumn() ?? '');

  if ($nombreDestino === 'persona externa') {
    $esOtros = true;
        // Validar que se haya ingresado el nombre del destinatario externo
    if (empty(trim($enviadoA))) {
      header("Location: ../movimientos.php?id=$herramientaId&error=persona_externa_vacia");
      exit();
    }
  }


  // Validación: destino diferente o persona externa con nombre
  if (!$esMismoDestino || ($esMismoDestino && $esOtros && !empty($enviadoA))) {
    // Obtener aprobador (solo si es admin o supervisor)
    $usuarioAprobador = null;
    if (isset($_SESSION['rol']) && in_array($_SESSION['rol'], ['administrador', 'supervisor'])) {
      $usuarioAprobador = $_SESSION['nombre_apellido'] ?? $_SESSION['usuario'] ?? null;
    }

    // Insertar movimiento
    $stmtMovimiento = $conexion->prepare("
      INSERT INTO movimientos (herramienta_id, origen, destino, persona_destino, fecha_envio, proceso, aprobado_por)
      VALUES (:herramienta_id, :origen, :destino, :persona_destino, NOW(), :proceso, :aprobado_por)
    ");
    $stmtMovimiento->execute([
      ':herramienta_id' => $herramientaId,
      ':origen' => $origenId,
      ':destino' => $nuevoDestinoId,
      ':persona_destino' => $enviadoA,
      ':proceso' => $proceso,
      ':aprobado_por' => $usuarioAprobador
    ]);

    // Actualizar estado siempre
    $stmtActualizarEstadoH = $conexion->prepare("
      UPDATE herramientas SET estado = :estado WHERE id = :id
    ");
    $stmtActualizarEstadoH->execute([
      ':estado' => $estadoH,
      ':id' => $herramientaId
    ]);

    // ✅ Si es administrador y destino es "persona externa", actualizar también la fábrica
    if ($esOtros && isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') {
      $stmtActualizarFabrica = $conexion->prepare("
        UPDATE herramientas SET id_fabrica = :nuevo_id WHERE id = :id
      ");
      $stmtActualizarFabrica->execute([
        ':nuevo_id' => $nuevoDestinoId,
        ':id' => $herramientaId
      ]);
    }

    // Limpiar movimientos antiguos (dejar solo 3 últimos 'enviado')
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
      $stmtEliminar = $conexion->prepare("DELETE FROM movimientos WHERE id IN ($placeholders)");
      $stmtEliminar->execute($idsAEliminar);
    }
  // Obtener nombre de la fábrica origen para volver a ella
  $stmtFabrica = $conexion->prepare("SELECT nombre_fabrica FROM fabricas WHERE id = :id");
  $stmtFabrica->execute([':id' => $origenId]);
  $fabricaNombre = urlencode(strtolower($stmtFabrica->fetchColumn() ?? ''));

  if ($esOtros && isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') {
    header("Location: ../listaHerramientas.php?fabrica=$fabricaNombre&editado=ok&tipo=enviado");
  } else {
    header("Location: ../listaHerramientas.php?fabrica=$fabricaNombre&guardado=ok&tipo=movimiento");
  }


    exit();
  } else {
    header("Location: ../movimientos.php?id=$herramientaId&error=destino_igual");
exit();
  }

}
