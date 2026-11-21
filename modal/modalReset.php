<?php if (!empty($mostrarModalExito) || !empty($mostrarModalError)): ?>
  <div class="modal fade" id="modalMensaje" tabindex="-1" aria-labelledby="resetModalTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header reset-message-header">
          <h5 id="resetModalTitle" class="modal-title text-white d-flex align-items-center gap-2">
            <span class="reset-message-icon <?= !empty($mostrarModalExito) ? 'reset-message-icon-success' : 'reset-message-icon-error' ?>" aria-hidden="true"><?= !empty($mostrarModalExito) ? '&#10003;' : '!' ?></span>
            <?= !empty($mostrarModalExito) ? '¡Contraseña cambiada!' : 'Error' ?>
          </h5>
        </div>
        <div class="modal-body">
          <?= !empty($mostrarModalExito)
            ? 'Tu contraseña se actualizó correctamente. Si esta pestaña sigue abierta, ciérrala y vuelve al inicio de sesión que ya tienes abierto.'
            : htmlspecialchars($mensajeError)
          ?>
        </div>
        <div class="modal-footer">
          <?php if (!empty($mostrarModalExito)): ?>
            <button type="button" class="btn reset-message-button" id="closeResetTab">Cerrar pestaña</button>
          <?php else: ?>
            <button type="button" class="btn reset-message-button" data-bs-dismiss="modal">Cerrar</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.addEventListener('DOMContentLoaded', () => {
      const modal = new bootstrap.Modal(document.getElementById('modalMensaje'));
      modal.show();
      const closeTabButton = document.getElementById('closeResetTab');
      if (closeTabButton) {
        const closeTab = () => window.close();
        closeTabButton.addEventListener('click', closeTab);
      }
    });
  </script>
<?php endif; ?>
