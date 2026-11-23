<?php
include('templates/header.php');
$errorAlta = $_SESSION['error_alta_herramienta'] ?? '';
unset($_SESSION['error_alta_herramienta']);
?>

<form class="row g-3" id="formHerramienta" method="POST" novalidate data-error-alta="<?= htmlspecialchars($errorAlta, ENT_QUOTES, 'UTF-8') ?>" action="<?= $esEdicion ? 'crudH/editar.php?id=' . $idEditar : 'crudH/agregar.php' ?>">
  <div class="col-12">
    <label for="inputAddress" class="form-label">Nombre</label>
    <input type="text" class="form-control" name="nombreH" placeholder="Nombre de la herramienta"
      value="<?= $herramientaActual['nombre_herramienta'] ?? '' ?>" required>
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Descripción</label>
    <input type="text" class="form-control" name="descripcionH" placeholder="Descripción"
      value="<?= $herramientaActual['descripcion'] ?? '' ?>" required>
  </div>
  <?php if ($esEdicion): ?>
    <div class="col-md-4">
      <label for="codigoHerramienta" class="form-label">Código (opcional)</label>
      <input type="text" class="form-control" id="codigoHerramienta" name="codigoH" maxlength="250"
        value="<?= htmlspecialchars($herramientaActual['codigo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>
  <?php else: ?>
    <div class="col-md-4">
      <label for="cantidadH" class="form-label">Cantidad</label>
      <input type="number" class="form-control" id="cantidadH" name="cantidadH" value="1" min="1" max="200" required>
    </div>
  <?php endif; ?>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Estado</label>
    <select class="form-select" name="estadoH" required>
      <option <?= (!isset($herramientaActual['estado'])) ? 'selected' : '' ?>>Seleccionar</option>
      <option <?= (isset($herramientaActual['estado']) && $herramientaActual['estado'] == 'bueno') ? 'selected' : '' ?> value="bueno">Bueno</option>
      <option <?= (isset($herramientaActual['estado']) && $herramientaActual['estado'] == 'malo') ? 'selected' : '' ?> value="malo">Malo</option>
    </select>
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Fabrica</label>
    <select class="form-select" name="fabricaH" required>
      <option>Seleccionar</option>
      <?php foreach ($fabricas as $fabrica): ?>
        <?php if (strtolower($fabrica['nombre_fabrica']) !== 'persona externa' && strtolower($fabrica['nombre_fabrica']) !== 'sin asignacion'): ?>
          <option value="<?= htmlspecialchars($fabrica['nombre_fabrica'], ENT_QUOTES, 'UTF-8') ?>" <?= (isset($herramientaActual['nombre_fabrica']) && $fabrica['nombre_fabrica'] == $herramientaActual['nombre_fabrica']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($fabrica['nombre_fabrica'], ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endif; ?>
      <?php endforeach; ?>

    </select>
  </div>

  <?php if (!$esEdicion): ?>
    <fieldset class="col-12">
      <legend class="fs-6 mb-1">Códigos de las herramientas</legend>
      <p class="form-text mt-0 mb-2">Deja vacío el código de cualquier unidad que no tenga uno.</p>
      <div id="codigosHerramientas" class="row g-2">
        <div class="col-sm-6 col-md-4">
          <label for="codigoHerramienta1" class="form-label">Código 1</label>
          <input type="text" class="form-control" id="codigoHerramienta1" name="codigosH[]" maxlength="250">
        </div>
      </div>
    </fieldset>
  <?php endif; ?>

  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="<?= $esEdicion ? 'editar' : 'agregar' ?>" value="1">
      <?= $esEdicion ? 'Actualizar' : 'Agregar' ?>
    </button>



    <a href="listaHerramientas.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>


<?php include('templates/footer.php'); ?>

<script>
  const formHerramienta = document.getElementById('formHerramienta');
  const cantidadHerramientas = document.getElementById('cantidadH');
  const listaCodigos = document.getElementById('codigosHerramientas');

  const avisoHerramienta = document.getElementById('modalError');
  const cuerpoAvisoHerramienta = avisoHerramienta.querySelector('.modal-body');
  const textoOriginalHerramienta = cuerpoAvisoHerramienta.textContent;

  function mostrarAvisoHerramienta(texto) {
    cuerpoAvisoHerramienta.textContent = texto;
    avisoHerramienta.addEventListener('hidden.bs.modal', () => {
      cuerpoAvisoHerramienta.textContent = textoOriginalHerramienta;
    }, { once: true });
    bootstrap.Modal.getOrCreateInstance(avisoHerramienta).show();
  }

  if (formHerramienta.dataset.errorAlta) {
    mostrarAvisoHerramienta(formHerramienta.dataset.errorAlta);
  }

  if (cantidadHerramientas) {
    cantidadHerramientas.addEventListener('input', () => {
      if (!cantidadHerramientas.value || !cantidadHerramientas.validity.valid) return;

      const cantidad = cantidadHerramientas.valueAsNumber;
      for (let indice = 0; indice < cantidad; indice++) {
        if (listaCodigos.children[indice]) {
          listaCodigos.children[indice].hidden = false;
          listaCodigos.children[indice].querySelector('input').disabled = false;
          continue;
        }

        const grupo = listaCodigos.firstElementChild.cloneNode(true);
        const campo = grupo.querySelector('input');
        const etiqueta = grupo.querySelector('label');
        campo.id = 'codigoHerramienta' + (indice + 1);
        campo.value = '';
        etiqueta.htmlFor = campo.id;
        etiqueta.textContent = 'Código ' + (indice + 1);
        listaCodigos.append(grupo);
      }

      for (let indice = cantidad; indice < listaCodigos.children.length; indice++) {
        listaCodigos.children[indice].hidden = true;
        listaCodigos.children[indice].querySelector('input').disabled = true;
      }
    });

  }

  let guardandoHerramientas = false;
  formHerramienta.addEventListener('submit', async (evento) => {
    if (evento.defaultPrevented) return;
    evento.preventDefault();
    if (guardandoHerramientas) return;

    const boton = evento.submitter ?? formHerramienta.querySelector('button[type="submit"]');
    const datos = new FormData(formHerramienta, boton);
    guardandoHerramientas = true;
    boton.disabled = true;

    try {
      const respuesta = await fetch(formHerramienta.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body: datos,
      });
      if (respuesta.headers.get('Content-Type')?.startsWith('application/json')) {
        const { mensaje } = await respuesta.json();
        mostrarAvisoHerramienta(mensaje);
        return;
      }
      if (!respuesta.ok || !respuesta.redirected) throw new Error();
      window.location.assign(respuesta.url);
    } catch {
      mostrarAvisoHerramienta('Guardado sin confirmar. Revisa el listado de herramientas.');
    } finally {
      guardandoHerramientas = false;
      boton.disabled = false;
    }
  });
</script>