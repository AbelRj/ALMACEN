<?php
include('templates/header.php'); ?>

<form class="row g-3" id="formUsuario" method="POST" novalidate action="<?= $esEdicion ? 'crudU/editarU.php?id=' . $idEditar : 'crudU/agregarU.php' ?>">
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

  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="<?= $esEdicion ? 'editar' : 'agregar' ?>" value="1">
      <?= $esEdicion ? 'Actualizar' : 'Agregar' ?>
    </button>
    <a href="listaUsuarios.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>



<?php include('templates/footer.php'); ?>

