<?php
include('templates/header.php');
$errorFabrica = $_SESSION['error_formulario_fabrica'] ?? null;
if ($errorFabrica !== null && $errorFabrica['id'] === ($_GET['id'] ?? null)) {
    unset($_SESSION['error_formulario_fabrica']);
} else {
    $errorFabrica = null;
}
?>

<form autocomplete="off" class="row g-3" id="formFabrica" method="POST" data-error-fabrica="<?= htmlspecialchars($errorFabrica['mensaje'] ?? '', ENT_QUOTES, 'UTF-8') ?>" action="<?= $esEdicion ? 'crudF/editarF.php?id=' . $idEditar : 'crudF/agregarF.php' ?>">
  <div class="col-12">
    <label for="inputAddress" class="form-label">Nombre </label>
    <input type="text" autocomplete="off" class="form-control" name="nombreF" placeholder="Nombre"
      value="<?= htmlspecialchars($errorFabrica['nombre'] ?? $fabricaActual['nombre_fabrica'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Lugar</label>
    <input type="text" autocomplete="off" class="form-control" name="lugarF" placeholder="Lugar"
      value="<?= htmlspecialchars($errorFabrica['lugar'] ?? $fabricaActual['lugar'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="<?= $esEdicion ? 'editar' : 'agregar' ?>" value="1">
      <?= $esEdicion ? 'Actualizar' : 'Agregar' ?>
    </button>
    <a href="listaFabricas.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>



<?php include('templates/footer.php'); ?>

<script>
  const formularioFabrica = document.getElementById('formFabrica');
  if (formularioFabrica.dataset.errorFabrica) {
    const aviso = document.getElementById('modalError');
    const cuerpo = aviso.querySelector('.modal-body');
    const mensajeOriginal = cuerpo.textContent;
    cuerpo.textContent = formularioFabrica.dataset.errorFabrica;
    aviso.addEventListener('hidden.bs.modal', () => {
      cuerpo.textContent = mensajeOriginal;
      formularioFabrica.elements.nombreF.focus();
    }, { once: true });
    bootstrap.Modal.getOrCreateInstance(aviso).show();
  }
</script>