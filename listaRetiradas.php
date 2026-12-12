<?php include('templates/header.php'); 

$hRetiradas = $conexion->prepare("SELECT * FROM eliminados_herramientas");
$hRetiradas->execute();
$retiradas = $hRetiradas->fetchAll(PDO::FETCH_ASSOC);


?>

<div id="contenedorRetiradas" style="visibility: hidden;">
  <table id="tablaRetiradas" class="table table-striped table-bordered" style="width:100%">
    <thead class="table-dark text-center">
      <tr>
        <th>Nombre</th>
        <th>Descripción</th>
        <th class="col-marca">Marca</th>
        <th class="col-modelo">Modelo</th>
        <th class="col-foto" data-dt-order="disable">Foto</th>
        <th>Código</th>
        <th class="col-talla">Talla</th>
        <th>Estado</th>
        <th>Fabrica</th>
        <th>Motivo</th>
        <th class="text-wrap">Persona responsable</th>
        <th>Fecha</th>
        <th class="text-wrap">Eliminada por</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($retiradas as $eliminado): ?>
        <tr>
          <td>
            <?= htmlspecialchars($eliminado['nombre_herramienta'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
          </td>
          <td><?= htmlspecialchars($eliminado['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="text-wrap text-break"><?= htmlspecialchars(($eliminado['marca'] ?? '') !== '' ? $eliminado['marca'] : '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td class="text-wrap text-break"><?= htmlspecialchars(($eliminado['modelo'] ?? '') !== '' ? $eliminado['modelo'] : '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <div class="border rounded bg-light overflow-hidden" style="width: 44px; height: 44px;">
              <?php if (!empty($eliminado['foto_id'])): ?>
                <?php $urlFoto = 'crudH/foto.php?id=' . (int) $eliminado['foto_id']; ?>
                <button type="button" class="d-block w-100 h-100 border-0 p-0 bg-transparent"
                  data-bs-toggle="modal" data-bs-target="#modalFotoHerramienta"
                  aria-label="Ver foto de <?= htmlspecialchars($eliminado['nombre_herramienta'] ?? 'la herramienta', ENT_QUOTES, 'UTF-8') ?>">
                  <img src="<?= $urlFoto ?>" class="d-block w-100 h-100" style="object-fit: contain;"
                    width="44" height="44" loading="lazy" decoding="async" alt="Foto de la herramienta">
                </button>
              <?php endif; ?>
            </div>
          </td>
          <td><?= htmlspecialchars($eliminado['codigo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($eliminado['talla'] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars(etiquetaEstadoHerramienta($eliminado['estado'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($eliminado['fabrica'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="text-wrap text-break"><?= htmlspecialchars($eliminado['motivo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="text-wrap text-break"><?= htmlspecialchars($eliminado['responsable_nombre'] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($eliminado['fecha_eliminacion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($eliminado['eliminado_por'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include('modal/visorFotoHerramienta.php'); ?>

<?php include('templates/footer.php'); ?>