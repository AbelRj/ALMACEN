<!-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN CON INPUT DE MOTIVO  -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <form autocomplete="off" id="formEliminar" method="POST" action="">
      <?php if (isset($tokenCancelarEnvio)): ?>
        <input type="hidden" name="csrf_cancelar_envio" value="<?= $tokenCancelarEnvio ?>">
      <?php endif; ?>
      <div class="modal-content border-light">
        <div class="modal-header bg-light">
          <h5 class="modal-title" id="modalEliminarLabel">Confirmar eliminación</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          ¿Estás seguro que deseas eliminar <strong id="nombreElementoModal"></strong>?
          <input type="hidden" name="id" id="idHerramientaEliminar">

          <!-- Campo motivo (solo visible para herramientas) -->
          <div class="form-group mt-3" id="motivoGroup" style="display: none;">
            <label for="motivo">Motivo de eliminación:</label>
            <input type="text" autocomplete="off" class="form-control" name="motivo" id="motivo" maxlength="250" placeholder="Ej: Se perdió, se rompió, etc.">
          </div>
          <?php if (($paginaActual ?? '') === 'listaHerramientas.php' && ($_SESSION['rol'] ?? '') === 'administrador'): ?>
            <?php $personalResponsable = $conexion->query("SELECT id, nombre_apellido FROM personal WHERE cargo = 'operario' ORDER BY nombre_apellido, id"); ?>
            <div class="mt-3" id="responsableGroup" hidden>
              <label for="responsablePersonal" class="form-label">Persona responsable (opcional)</label>
              <select class="form-select" id="responsablePersonal" name="responsable_personal_id" disabled>
                <option value="">Sin identificar</option>
                <?php foreach ($personalResponsable as $persona): ?>
                  <option value="<?= (int) $persona['id'] ?>">
                    <?= htmlspecialchars($persona['nombre_apellido'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
    const nombreElemento = document.getElementById('nombreElementoModal');
    const idInput = document.getElementById('idHerramientaEliminar');
    const formEliminar = document.getElementById('formEliminar');
    const motivoGroup = document.getElementById('motivoGroup');
    const inputMotivo = document.getElementById('motivo');
    const responsableGroup = document.getElementById('responsableGroup');
    const responsable = document.getElementById('responsablePersonal');

    document.addEventListener('click', function (evento) {
      const boton = evento.target.closest('.btnEliminar');
      if (!boton) return;
        const id = boton.getAttribute('data-id');
        const nombre = boton.getAttribute('data-nombre') || '';
        const ruta = boton.getAttribute('data-url');
        const tipo = boton.getAttribute('data-tipo') || '';

        // ✅ Rellenar input oculto con ID
        idInput.value = id;

        // ✅ Mostrar nombre en el modal
        nombreElemento.textContent = nombre;

        // ✅ Asignar acción del formulario con ID incluido en la URL
        formEliminar.action = `${ruta}?id=${id}`;

        // ✅ Mostrar input de motivo solo para herramientas
        if (responsable) {
          const esHerramienta = tipo === 'herramienta';
          responsableGroup.hidden = !esHerramienta;
          responsable.disabled = !esHerramienta;
          responsable.value = '';
        }
        inputMotivo.value = '';
        if (tipo === 'herramienta') {
          motivoGroup.style.display = 'block';
          inputMotivo.setAttribute('required', 'required');
        } else {
          motivoGroup.style.display = 'none';
          inputMotivo.removeAttribute('required');
        }

        // ✅ Mostrar modal
        modal.show();
    });
  });
</script>
