<?php
$envio = null;
if (isset($_GET['envio'])) {
    require_once __DIR__ . '/bd.php';
    require_once __DIR__ . '/sesion.php';
    exigirSesionVigente($conexion, 'login.php');
    if (($_SESSION['rol'] ?? '') !== 'administrador') {
        http_response_code(403);
        exit('Acceso denegado.');
    }

    $envioId = filter_input(INPUT_GET, 'envio', FILTER_VALIDATE_INT);
    $herramientaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $consulta = $conexion->prepare("SELECT id, destino, persona_destino FROM movimientos WHERE id = ? AND herramienta_id = ? AND proceso = 'pendiente'");
    $consulta->execute([$envioId ?: 0, $herramientaId ?: 0]);
    $envio = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$envio) {
        http_response_code(409);
        exit('El envío ya no está pendiente.');
    }
    $_SESSION['csrf_editar_envio'] ??= bin2hex(random_bytes(32));
}
include('templates/header.php'); ?>

<form autocomplete="off" class="row gx-3 gy-3 m-0" method="POST" action="<?= $envio ? 'crudM/cambiarDestino.php' : 'crudM/agregarM.php' ?>">
  <?php if ($envio): ?>
    <input type="hidden" name="envio_id" value="<?= (int) $envio['id'] ?>">
    <input type="hidden" name="csrf_editar_envio" value="<?= $_SESSION['csrf_editar_envio'] ?>">
  <?php endif; ?>
  <input type="hidden" name="id_herramienta" value="<?= $herramientaActual['id'] ?? '' ?>">
  <div class="col-sm-2">
    <label for="nombreHerramienta" class="form-label">Nombre:</label>
    <input type="text" autocomplete="off" class="form-control" id="nombreHerramienta" placeholder="Nombre de la herramienta"
      value="<?= $herramientaActual['nombre_herramienta'] ?? '' ?>" readonly>
  </div>

  <div class="col-sm-2">
    <label for="codigoHerramienta" class="form-label">Código:</label>
    <input type="text" autocomplete="off" class="form-control" id="codigoHerramienta" placeholder="Código"
      value="<?= $herramientaActual['codigo'] ?? '' ?>" readonly>
  </div>

  <div class="col-sm-2">
    <label for="estadoHerramienta" class="form-label">Estado</label>
    <input type="text" class="form-control" id="estadoHerramienta"
      value="<?= htmlspecialchars(etiquetaEstadoHerramienta($herramientaActual['estado'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
  </div>

  <div class="col-sm-2">
    <label for="origenHerramienta" class="form-label">Origen:</label>
    <input type="text" autocomplete="off" class="form-control" id="origenHerramienta" placeholder="Origen"
      value="<?= htmlspecialchars($herramientaActual['nombre_fabrica'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly>
  </div>

  <div class="col-sm-2">
    <label for="origenHerramienta" class="form-label">Destino:</label>
    <select class="form-select" name="destino_id" <?= $envio ? 'data-edicion' : '' ?>>
      <option value="">Seleccionar</option>
      <?php foreach ($fabricas as $fabrica): ?>
        <?php if (strtolower($fabrica['nombre_fabrica']) === 'sin asignacion') continue; ?>
        <option value="<?= (int) $fabrica['id'] ?>" <?= (int) ($envio['destino'] ?? 0) === (int) $fabrica['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($fabrica['nombre_fabrica'], ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-sm-2" id="campoEnviadoA" style="display:none;">
    <label for="enviado_a" class="form-label">Persona Externa:</label>
    <input type="text" autocomplete="off" class="form-control" name="enviado_a" id="enviado_a" placeholder="Nombre destino alternativo" maxlength="250"
      value="<?= htmlspecialchars($envio['persona_destino'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <?php
  $valorProceso = 'pendiente'; // Valor por defecto
  //if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') { $valorProceso = 'enviado';}
  ?>
  <div class="col-sm-2">
    <label for="proceso" class="form-label">Proceso</label>
    <input type="text" autocomplete="off" class="form-control" name="proceso" value="<?= $valorProceso ?>" readonly>
  </div>

  <div class="col-12 text-center">
    <button type="submit" class="btn btn-primary mt-2" name="mover"><?= $envio ? 'Guardar cambios' : 'Enviar' ?></button>
    <a href="listaHerramientas.php" class="btn btn-secondary mt-2">Cancelar</a>
  </div>
</form>

<?php include('historialMH.php'); ?>
<?php include('modal/modalErrorDestino.php'); ?>

<?php include('templates/footer.php'); ?>