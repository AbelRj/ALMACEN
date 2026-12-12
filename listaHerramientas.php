<?php include('templates/header.php'); ?>

<?php
$rolEstadoHerramienta = $_SESSION['rol'] ?? '';
$puedeAbrirEstado = !empty($_SESSION['usuario']) && in_array($rolEstadoHerramienta, ['administrador', 'supervisor'], true);
if ($puedeAbrirEstado && empty($_SESSION['csrf_estado_herramienta'])) {
    $_SESSION['csrf_estado_herramienta'] = bin2hex(random_bytes(32));
}
?>
<style>
  @media (max-width: 768px) {
    #contenedorHerramientas .col-fabrica-herramienta {
      width: 150px;
      min-width: 150px;
      white-space: normal;
      overflow-wrap: anywhere;
    }
  }
</style>

<div class="table-responsive" id="contenedorHerramientas" style="visibility: hidden;">
  <table id="tablaHerramientas" class="table table-striped table-bordered" style="width:100%">
    <thead class="table-dark text-center">
      <tr>
        <th>Nombre</th>
        <th>Descripción</th>
        <th class="col-marca">Marca</th>
        <th class="col-modelo">Modelo</th>
        <th class="col-foto" data-dt-order="disable">Foto</th>
        <th class="col-codigo-herramienta">Código</th>
        <th class="col-talla">Talla</th>
        <th>Estado</th>
        <th class="col-fabrica-herramienta">Fábrica</th>
        <th class="col-acciones" data-dt-order="disable">Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php include __DIR__ . '/templates/filasHerramientas.php'; ?>
    </tbody>
  </table>
</div>

<?php include('modal/visorFotoHerramienta.php'); ?>


<?php if ($puedeAbrirEstado) include('modal/modalEstadoHerramienta.php'); ?>
<?php include('templates/footer.php'); ?>