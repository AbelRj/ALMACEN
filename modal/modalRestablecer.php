<?php if (!empty($success) || !empty($error)): ?>
  <div class="modal fade" id="modalMensaje" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header reset-message-header">
          <h5 class="modal-title text-white d-flex align-items-center gap-2">
            <span class="reset-message-icon <?= !empty($success) ? 'reset-message-icon-success' : 'reset-message-icon-error' ?>" aria-hidden="true"><?= !empty($success) ? '&#10003;' : '!' ?></span>
            <?= !empty($success) ? 'Correo enviado' : 'Error' ?>
          </h5>
        </div>
        <div class="modal-body">
          <p><?= !empty($success) ? $success : $error ?></p>
        </div>
        <div class="modal-footer">
          <?php if (!empty($success)): ?>
            <a href="login.php" class="btn reset-message-button">Ir al login</a>
          <?php else: ?>
            <button class="btn reset-message-button" data-bs-dismiss="modal">Cerrar</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.addEventListener('DOMContentLoaded', () => {
      const modal = new bootstrap.Modal(document.getElementById('modalMensaje'));
      modal.show();
    });
  </script>
<?php endif; ?>
