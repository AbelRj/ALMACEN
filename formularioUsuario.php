<?php
include('templates/header.php'); ?>

<form class="row g-3" id="formUsuario" method="POST" enctype="multipart/form-data" novalidate action="<?= $esEdicion ? 'crudU/editarU.php?id=' . $idEditar : 'crudU/agregarU.php' ?>">
  <div class="col-12">
    <label for="inputAddress" class="form-label">Nombre y Apellido</label>
    <input type="text" class="form-control" name="nombreyapellidoU" placeholder="Nombre y apellido"
      value="<?= $usuarioActual['nombre_apellido'] ?? '' ?>">
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label">Fecha de nacimiento</label>
    <input type="date" class="form-control" name="fechaU"
      value="<?= $usuarioActual['fecha_nacimiento'] ?? '' ?>">
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Nombre de Usuario</label>
    <input type="text" class="form-control" name="nombreU" placeholder="Nombre de usuario"
      value="<?= $usuarioActual['nombre_usuario'] ?? '' ?>">
  </div>
<div class="col-md-12">
    <label for="passwordU" class="form-label">Contraseña</label>

    <div class="input-group">
        <input type="password"
            class="form-control"
            id="passwordU"
            name="passwordU"
            placeholder="<?= $esEdicion ? 'Dejar en blanco para mantener contraseña actual' : 'Escriba una contraseña' ?>">

        <button class="btn btn-outline-secondary"
            type="button"
            id="togglePassword">
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>
  <div class="col-md-12">
    <?php
    require_once __DIR__ . '/crudU/correoUnico.php';
    $mensajeCorreo = mensajeValidacionUsuario((string) ($_GET['errorCorreo'] ?? ''));
    ?>
    <label for="emailU" class="form-label">Correo electrónico</label>
    <input type="email" class="form-control" id="emailU"
      name="emailU" placeholder="Correo electrónico" required
      data-error-correo="<?= htmlspecialchars($mensajeCorreo, ENT_QUOTES, 'UTF-8') ?>"
      value="<?= htmlspecialchars($usuarioActual['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Fabrica</label>
    <select class="form-select" name="fabricaU" required>
      <option value="">Seleccionar</option>
      <?php foreach ($fabricas as $fabrica): ?>
        <?php if (strtolower($fabrica['nombre_fabrica']) !== 'persona externa'): ?>
          <option value="<?= (int) $fabrica['id'] ?>" <?= (int) ($usuarioActual['fabrica_id'] ?? 0) === (int) $fabrica['id'] ? 'selected' : '' ?>>
            <?= str_replace(' ', '&nbsp;', htmlspecialchars($fabrica['nombre_fabrica'], ENT_QUOTES, 'UTF-8')) ?>
          </option>
        <?php endif; ?>
      <?php endforeach; ?>

    </select>
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Rol</label>
    <select class="form-select" name="rolU">
      <option <?= (!isset($usuarioActual['rol'])) ? 'selected' : '' ?>>Seleccionar</option>
      <option <?= (isset($usuarioActual['rol']) && $usuarioActual['rol'] == 'supervisor') ? 'selected' : '' ?> value="supervisor">Supervisor</option>
      <option <?= (isset($usuarioActual['rol']) && $usuarioActual['rol'] == 'administrador') ? 'selected' : '' ?> value="administrador">Administrador</option>
    </select>
  </div>

  <div class="col-md-4">
    <label for="telefonoU" class="form-label">Teléfono (opcional)</label>
    <input type="tel" class="form-control" id="telefonoU" name="telefonoU" maxlength="32" autocomplete="tel"
      value="<?= htmlspecialchars($usuarioActual['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>
  <div class="col-12">
    <label for="redesSocialesU" class="form-label">Redes sociales (opcional)</label>
    <textarea class="form-control" id="redesSocialesU" name="redesSocialesU" rows="2" maxlength="500"
      placeholder="Usuario o enlace, uno por línea"><?= htmlspecialchars($usuarioActual['redes_sociales'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
  </div>
  <div class="col-12">
    <label for="fotoUsuario" class="form-label"><?= !empty($usuarioActual['foto_mime']) ? 'Reemplazar foto (opcional)' : 'Foto (opcional)' ?></label>
    <div class="d-flex flex-wrap align-items-start gap-3">
      <div id="vistaPreviaFotoHerramienta" class="border rounded bg-light overflow-hidden flex-shrink-0"
        data-foto-actual="<?= !empty($usuarioActual['foto_mime']) ? 'crudU/foto.php?id=' . (int) $usuarioActual['id'] : '' ?>"
        style="width: 140px; height: 140px;">
        <button type="button" class="w-100 h-100 border-0 p-0 bg-transparent" id="ampliarFotoSeleccionada"
          data-bs-toggle="modal" data-bs-target="#modalFotoSeleccionada" aria-label="Ampliar foto del usuario" hidden>
          <img class="w-100 h-100" alt="Vista previa de la foto del usuario" style="object-fit: contain;">
        </button>
      </div>
      <div class="flex-grow-1" style="min-width: min(100%, 210px);">
        <input type="file" class="form-control" id="fotoUsuario" name="fotoU"
          accept="image/jpeg,image/png,image/webp" aria-describedby="ayudaFotoHerramienta">
        <div class="form-text" id="ayudaFotoHerramienta">JPG, PNG o WebP. Máximo 2 MB.</div>
        <input type="hidden" name="quitarFoto" id="quitarFoto" value="0">
        <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="botonQuitarFoto" hidden>Eliminar foto</button>
      </div>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="<?= $esEdicion ? 'editar' : 'agregar' ?>" value="1">
      <?= $esEdicion ? 'Actualizar' : 'Agregar' ?>
    </button>
    <a href="listaUsuarios.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>



<div class="modal fade" id="modalFotoSeleccionada" tabindex="-1" aria-label="Foto seleccionada" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent text-white border-0">
      <div class="modal-header border-0">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center">
        <img id="fotoSeleccionadaAmpliada" class="img-fluid" style="max-height: 70vh; object-fit: contain;" alt="Foto seleccionada">
      </div>
    </div>
  </div>
</div>
<script>
  const campoFotoHerramienta = document.getElementById('fotoUsuario');
  const vistaPreviaFotoHerramienta = document.getElementById('vistaPreviaFotoHerramienta');
  const imagenPreviaHerramienta = vistaPreviaFotoHerramienta.querySelector('img');
  const ampliarFotoSeleccionada = document.getElementById('ampliarFotoSeleccionada');
  const modalFotoSeleccionada = document.getElementById('modalFotoSeleccionada');
  const fotoSeleccionadaAmpliada = document.getElementById('fotoSeleccionadaAmpliada');
  modalFotoSeleccionada.addEventListener('show.bs.modal', () => {
    fotoSeleccionadaAmpliada.src = imagenPreviaHerramienta.src;
  });
  modalFotoSeleccionada.addEventListener('hidden.bs.modal', () => {
    fotoSeleccionadaAmpliada.removeAttribute('src');
  });
  const fotoActualHerramienta = vistaPreviaFotoHerramienta.dataset.fotoActual;
  let urlFotoHerramienta = null;

  const quitarFoto = document.getElementById('quitarFoto');
  const botonQuitarFoto = document.getElementById('botonQuitarFoto');

  function actualizarVistaFoto() {
    if (urlFotoHerramienta) URL.revokeObjectURL(urlFotoHerramienta);
    urlFotoHerramienta = null;
    ampliarFotoSeleccionada.hidden = true;
    imagenPreviaHerramienta.removeAttribute('src');

    const foto = campoFotoHerramienta.files[0];
    botonQuitarFoto.hidden = !foto && !fotoActualHerramienta;
    botonQuitarFoto.textContent = foto ? 'Quitar foto seleccionada'
      : (quitarFoto.value === '1' ? 'Deshacer eliminación' : 'Eliminar foto');
    if (foto && ['image/jpeg', 'image/png', 'image/webp'].includes(foto.type)) {
      urlFotoHerramienta = URL.createObjectURL(foto);
      imagenPreviaHerramienta.src = urlFotoHerramienta;
    } else if (fotoActualHerramienta && quitarFoto.value !== '1') {
      imagenPreviaHerramienta.src = fotoActualHerramienta;
    }
  }

  campoFotoHerramienta.addEventListener('change', () => {
    if (campoFotoHerramienta.files[0]) quitarFoto.value = '0';
    actualizarVistaFoto();
  });

  botonQuitarFoto.addEventListener('click', () => {
    if (campoFotoHerramienta.files[0]) {
      campoFotoHerramienta.value = '';
    } else {
      quitarFoto.value = quitarFoto.value === '1' ? '0' : '1';
    }
    actualizarVistaFoto();
  });

  imagenPreviaHerramienta.addEventListener('load', () => {
    ampliarFotoSeleccionada.hidden = false;
  });

  actualizarVistaFoto();

</script>
<?php include('templates/footer.php'); ?>

