<div class="modal fade" id="modalEstadoHerramienta" tabindex="-1" aria-labelledby="tituloEstadoHerramienta" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form class="modal-content" id="formEstadoHerramienta">
      <div class="modal-header bg-light">
        <h5 class="modal-title" id="tituloEstadoHerramienta">Estado de la herramienta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p class="fw-semibold mb-3" id="nombreEstadoHerramienta"></p>
        <input type="hidden" name="id">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_estado_herramienta'], ENT_QUOTES, 'UTF-8') ?>">
        <label for="nuevoEstadoHerramienta" class="form-label">Estado</label>
        <select class="form-select" id="nuevoEstadoHerramienta" name="estado" required>
          <option value="operativa">Operativa</option>
          <option value="inoperativa">Inoperativa</option>
        </select>
        <p class="text-danger mt-2 mb-0" id="errorEstadoHerramienta" role="alert" hidden></p>
        <?php if ($rolEstadoHerramienta === 'administrador'): ?>
          <section class="mt-4" aria-labelledby="tituloHistorialEstado">
            <h6 id="tituloHistorialEstado">Historial de estado</h6>
            <p id="resumenHistorialEstado" aria-live="polite"></p>
            <table class="table table-sm mb-0" id="tablaHistorialEstado" hidden>
              <thead><tr><th>Fecha y hora</th><th>Anterior</th><th>Nuevo</th></tr></thead>
              <tbody></tbody>
            </table>
          </section>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar estado</button>
      </div>
    </form>
  </div>
</div>
<script src="js/estadoHerramienta.js?v=<?= filemtime(__DIR__ . '/../js/estadoHerramienta.js') ?>"></script>
