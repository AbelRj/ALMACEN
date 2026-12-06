<?php include('templates/header.php'); ?>

<?php
$rolEstadoHerramienta = $_SESSION['rol'] ?? '';
$fabricaEstadoHerramienta = (int) ($_SESSION['fabrica_id'] ?? 0);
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
        <th class="col-foto" data-dt-order="disable">Foto</th>
        <th class="col-codigo-herramienta">Código</th>
        <th class="col-talla">Talla</th>
        <th>Estado</th>
        <th class="col-fabrica-herramienta">Fábrica</th>
        <th class="col-acciones" data-dt-order="disable">Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($herramientas as $herramienta): ?>
        <tr>
          <td><?= htmlspecialchars($herramienta['nombre_herramienta'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
<td>
  <?= htmlspecialchars($herramienta['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
</td>
          <td>
            <div class="border rounded bg-light overflow-hidden" style="width: 44px; height: 44px;">
              <?php if (!empty($herramienta['foto_id'])): ?>
                <?php $urlFoto = 'crudH/foto.php?id=' . (int) $herramienta['foto_id']; ?>
                <button type="button" class="d-block w-100 h-100 border-0 p-0 bg-transparent"
                  data-bs-toggle="modal" data-bs-target="#modalFotoHerramienta"
                  aria-label="Ver foto de <?= htmlspecialchars($herramienta['nombre_herramienta'] ?? 'la herramienta', ENT_QUOTES, 'UTF-8') ?>">
                  <img src="<?= $urlFoto ?>" class="d-block w-100 h-100" style="object-fit: contain;"
                    width="44" height="44" loading="lazy" decoding="async" alt="Foto de la herramienta">
                </button>
              <?php endif; ?>
            </div>
          </td>
          <td><?= htmlspecialchars($herramienta['codigo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($herramienta['talla'] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <?php
            $estadoHerramienta = $herramienta['estado'] ?? '';
            $puedeEditarEstado = $puedeAbrirEstado && ($rolEstadoHerramienta === 'administrador'
                || ($fabricaEstadoHerramienta > 0 && $fabricaEstadoHerramienta === (int) $herramienta['id_fabrica']));
            ?>
            <?php if ($puedeEditarEstado): ?>
              <button type="button" class="btn btn-sm btn-outline-secondary text-nowrap"
                data-bs-toggle="modal" data-bs-target="#modalEstadoHerramienta"
                data-herramienta="<?= (int) $herramienta['id'] ?>"
                data-estado="<?= htmlspecialchars($estadoHerramienta, ENT_QUOTES, 'UTF-8') ?>"
                data-nombre="<?= htmlspecialchars($herramienta['nombre_herramienta'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars(etiquetaEstadoHerramienta($estadoHerramienta), ENT_QUOTES, 'UTF-8') ?>
              </button>
            <?php else: ?>
              <?= htmlspecialchars(etiquetaEstadoHerramienta($estadoHerramienta), ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
          </td>
          <td class="col-fabrica-herramienta text-wrap text-break"><?= htmlspecialchars($herramienta['nombre_fabrica'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <div class="d-inline-flex flex-nowrap align-items-center gap-1">
              <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] === "administrador"): ?>
                <a href="formularioHerramienta.php?id=<?= $herramienta['id']; ?>" type="button" class="btn btn-dark">
                  <i class="bi bi-pencil"></i>
                </a>
              <?php endif; ?>

              <?php if ((isset($_SESSION["rol"]) && $_SESSION["rol"] === "administrador") || (isset($_SESSION["rol"], $_SESSION["fabrica_id"]) &&
                $_SESSION["rol"] === "supervisor" && $_SESSION["fabrica_id"] == $herramienta["id_fabrica"])): ?>

                <?php if (in_array($herramienta['id'], $pendientes)): ?>
                  <!-- Icono de X si hay movimiento pendiente -->
                  <button type="button" class="btn btn-secondary" disabled>
                    <i class="bi bi-x-lg"></i>
                  </button>
                <?php else: ?>
                  <!-- Botón de movimiento si no hay pendiente -->
                  <a href="movimientos.php?id=<?= $herramienta['id']; ?>" type="button" class="btn btn-light">
                    <i class="bi bi-rocket-takeoff"></i>
                  </a>
                <?php endif; ?>
              <?php endif; ?>

              <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] === "administrador"): ?>

                <!-- BOTÓN ELIMINAR -->
                <button type="button" class="btn btn-danger btnEliminar"
                  data-id="<?= $herramienta['id']; ?>"
                  data-nombre="<?= htmlspecialchars($herramienta['nombre_herramienta'], ENT_QUOTES, 'UTF-8'); ?>"
                  data-tipo="herramienta"
                  data-url="crudH/eliminar.php">
                  <i class="bi bi-trash3"></i>
                </button>

              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include('modal/visorFotoHerramienta.php'); ?>


<?php if ($puedeAbrirEstado) include('modal/modalEstadoHerramienta.php'); ?>
<?php include('templates/footer.php'); ?>