<?php include('templates/header.php'); ?>
<?php
$rolEnvio = $_SESSION['rol'] ?? '';
$puedeCancelarEnvio = in_array($rolEnvio, ['administrador', 'supervisor'], true);
if ($puedeCancelarEnvio) {
    $tokenCancelarEnvio = $_SESSION['csrf_cancelar_envio'] ??= bin2hex(random_bytes(32));
}
?>

<!-- TABLA DE MOVIMIENTOS -->
  <div class="mb-3" id="accionesEnvios" <?= empty($movimientos) ? 'hidden' : '' ?>>
    <a href="crudM/aprobarTodoM.php" class="btn btn-primary">
      <i class="bi bi-check-all"></i> Aprobar todo
    </a>
  </div>
<div class="table-responsive" id="contenedorMovimientos" style="visibility: hidden;">
  <table id="tablaMovimientos" class="table table-striped table-bordered nowrap" style="width:100%">
    <thead class="table-dark text-center">
      <tr>
        <th>Herramienta</th>
        <th>Código</th>
        <th>Talla</th>
        <th>Estado</th>
        <th>Origen</th>
        <th>Destino</th>
        <th>Fecha de envío</th>
        <th>Proceso</th>
        <?php if ($puedeCancelarEnvio): ?><th>Acción</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php include __DIR__ . '/templates/filasEnvios.php'; ?>
    </tbody>
  </table>
</div>


<?php include('templates/footer.php'); ?>
