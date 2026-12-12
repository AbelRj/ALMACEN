<?php
include('templates/header.php');
$errorAlta = $_SESSION['error_alta_herramienta'] ?? '';
unset($_SESSION['error_alta_herramienta']);
?>

<form autocomplete="off" class="row g-3" id="formHerramienta" method="POST" enctype="multipart/form-data" novalidate data-error-alta="<?= htmlspecialchars($errorAlta, ENT_QUOTES, 'UTF-8') ?>" action="<?= $esEdicion ? 'crudH/editar.php?id=' . $idEditar : 'crudH/agregar.php' ?>">
  <div class="col-12">
    <label for="inputAddress" class="form-label">Nombre</label>
    <input type="text" autocomplete="off" class="form-control" name="nombreH" placeholder="Nombre de la herramienta"
      value="<?= $herramientaActual['nombre_herramienta'] ?? '' ?>" required>
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Descripción</label>
    <input type="text" autocomplete="off" class="form-control" name="descripcionH" placeholder="Descripción"
      value="<?= $herramientaActual['descripcion'] ?? '' ?>" required>
  </div>
  <div class="col-md-6">
    <label for="marcaH" class="form-label">Marca (opcional)</label>
    <input type="text" autocomplete="off" class="form-control" id="marcaH" name="marcaH" maxlength="100"
      value="<?= htmlspecialchars($herramientaActual['marca'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>
  <div class="col-md-6">
    <label for="modeloH" class="form-label">Modelo (opcional)</label>
    <input type="text" autocomplete="off" class="form-control" id="modeloH" name="modeloH" maxlength="100"
      value="<?= htmlspecialchars($herramientaActual['modelo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  </div>
  <?php if (!$esEdicion): ?>
    <div class="col-md-4">
      <label for="cantidadH" class="form-label">Cantidad</label>
      <input type="number" autocomplete="off" class="form-control" id="cantidadH" name="cantidadH" value="1" min="1" max="200" required>
    </div>
  <?php endif; ?>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Estado</label>
    <select class="form-select" name="estadoH" required>
      <option <?= (!isset($herramientaActual['estado'])) ? 'selected' : '' ?>>Seleccionar</option>
      <option <?= (isset($herramientaActual['estado']) && $herramientaActual['estado'] == 'operativa') ? 'selected' : '' ?> value="operativa">Operativa</option>
      <option <?= (isset($herramientaActual['estado']) && $herramientaActual['estado'] == 'inoperativa') ? 'selected' : '' ?> value="inoperativa">Inoperativa</option>
    </select>
  </div>
  <div class="col-md-4">
    <label for="fabricaHerramienta" class="form-label">Fábrica</label>
    <?php if ($esEdicion): ?>
      <input type="text" autocomplete="off" class="form-control" id="fabricaHerramienta"
        value="<?= htmlspecialchars($herramientaActual['nombre_fabrica'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly>
    <?php else: ?>
      <select class="form-select" id="fabricaHerramienta" name="fabricaH" required>
        <option value="">Seleccionar</option>
        <?php foreach ($fabricas as $fabrica): ?>
          <?php if (!in_array(strtolower($fabrica['nombre_fabrica']), ['persona externa', 'sin asignacion'], true)): ?>
            <option value="<?= htmlspecialchars($fabrica['nombre_fabrica'], ENT_QUOTES, 'UTF-8') ?>">
              <?= htmlspecialchars($fabrica['nombre_fabrica'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endif; ?>
        <?php endforeach; ?>
      </select>
    <?php endif; ?>
  </div>

  <?php
  $codigoActual = $esEdicion ? trim($herramientaActual['codigo'] ?? '') : '';
  $tallaActual = $esEdicion ? trim($herramientaActual['talla'] ?? '') : '';
  $tieneAmbos = $codigoActual !== '' && $tallaActual !== '';
  $tipoDato = $tieneAmbos ? 'pendiente' : ($tallaActual !== '' ? 'talla' : 'codigo');
  ?>
  <div class="col-12">
    <label for="fotoHerramienta" class="form-label"><?= !empty($herramientaActual['foto_id']) ? 'Reemplazar foto (opcional)' : 'Foto (opcional)' ?></label>
    <div class="d-flex flex-wrap align-items-start gap-3">
      <div id="vistaPreviaFotoHerramienta" class="border rounded bg-light overflow-hidden flex-shrink-0"
        data-foto-actual="<?= !empty($herramientaActual['foto_id']) ? 'crudH/foto.php?id=' . (int) $herramientaActual['foto_id'] : '' ?>"
        style="width: 140px; height: 140px;">
        <button type="button" class="w-100 h-100 border-0 p-0 bg-transparent" id="ampliarFotoSeleccionada"
          data-bs-toggle="modal" data-bs-target="#modalFotoSeleccionada" aria-label="Ampliar foto de la herramienta" hidden>
          <img class="w-100 h-100" alt="Vista previa de la foto de la herramienta" style="object-fit: contain;">
        </button>
      </div>
      <div class="flex-grow-1" style="min-width: min(100%, 210px);">
        <input type="file" class="form-control" id="fotoHerramienta" name="fotoH"
          accept="image/jpeg,image/png,image/webp" aria-describedby="ayudaFotoHerramienta">
        <div class="form-text" id="ayudaFotoHerramienta">JPG, PNG o WebP. Máximo 2 MB.<?= !$esEdicion ? ' La foto se comparte entre las unidades del lote.' : '' ?></div>
        <input type="hidden" name="quitarFoto" id="quitarFoto" value="0">
        <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="botonQuitarFoto" hidden>Eliminar foto</button>
      </div>
    </div>
  </div>

  <fieldset class="col-12">
    <legend class="fs-6 mb-1"><?= $esEdicion ? 'Identificación' : 'Datos por unidad' ?></legend>
    <div class="col-sm-5 col-md-4 mb-3">
      <label for="tipoDatoHerramienta" class="form-label">Tipo de dato</label>
      <select class="form-select" id="tipoDatoHerramienta">
        <?php if ($tieneAmbos): ?>
          <option value="pendiente" selected disabled>Elige qué dato conservar</option>
        <?php endif; ?>
        <option value="codigo" <?= $tipoDato === 'codigo' ? 'selected' : '' ?>>Código</option>
        <option value="talla" <?= $tipoDato === 'talla' ? 'selected' : '' ?>>Talla</option>
      </select>
    </div>
    <div id="datosHerramientas" class="row g-2">
      <div class="col-sm-6 col-md-4" data-detalle-dato hidden>
        <label for="valorDato1" class="form-label" data-valor-etiqueta>Dato</label>
        <input type="text" autocomplete="off" class="form-control" id="valorDato1" data-valor-dato>
        <input type="hidden" data-codigo name="<?= $esEdicion ? 'codigoH' : 'codigosH[]' ?>"
          value="<?= htmlspecialchars($codigoActual, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" data-talla name="<?= $esEdicion ? 'tallaH' : 'tallasH[]' ?>"
          value="<?= htmlspecialchars($tallaActual, ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>
  </fieldset>

  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="<?= $esEdicion ? 'editar' : 'agregar' ?>" value="1">
      <?= $esEdicion ? 'Actualizar' : 'Agregar' ?>
    </button>



    <a href="listaHerramientas.php" class="btn btn-secondary">Cancelar</a>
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

<?php include('templates/footer.php'); ?>

<script>
  const formHerramienta = document.getElementById('formHerramienta');
  const campoFotoHerramienta = formHerramienta.elements.fotoH;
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

  const cantidadHerramientas = document.getElementById('cantidadH');
  const datosHerramientas = document.getElementById('datosHerramientas');
  const tipoDatoHerramienta = document.getElementById('tipoDatoHerramienta');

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

  function conectarUnidad(unidad, numero) {
    const selector = tipoDatoHerramienta;
    const etiqueta = unidad.querySelector('[data-valor-etiqueta]');
    const valor = unidad.querySelector('[data-valor-dato]');
    const codigo = unidad.querySelector('[data-codigo]');
    const talla = unidad.querySelector('[data-talla]');
    const valores = { codigo: codigo.value, talla: talla.value.toUpperCase() };

    const actualizarEnvio = () => {
      if (selector.value === 'pendiente') return;
      codigo.value = selector.value === 'codigo' ? valores.codigo : '';
      talla.value = selector.value === 'talla' ? valores.talla : '';
    };

    const mostrarCampo = () => {
      const tipo = selector.value;
      valor.hidden = tipo === 'pendiente';
      etiqueta.hidden = valor.hidden;
      valor.value = valor.hidden ? '' : valores[tipo];
      etiqueta.textContent = (tipo === 'codigo' ? 'Código' : 'Talla o número') + (cantidadHerramientas ? ' ' + numero : '');
      valor.maxLength = tipo === 'codigo' ? 250 : 30;
      actualizarEnvio();
    };

    selector.addEventListener('change', mostrarCampo);
    valor.addEventListener('input', () => {
      if (selector.value === 'talla') valor.value = valor.value.toUpperCase();
      valores[selector.value] = valor.value;
      actualizarEnvio();
    });
    mostrarCampo();
  }

  datosHerramientas.firstElementChild.hidden = false;
  conectarUnidad(datosHerramientas.firstElementChild, 1);
  if (cantidadHerramientas) {
    const ajustarUnidades = () => {
      if (!cantidadHerramientas.value || !cantidadHerramientas.validity.valid) return;

      const cantidad = cantidadHerramientas.valueAsNumber;
      for (let indice = datosHerramientas.children.length; indice < cantidad; indice++) {
        const unidad = datosHerramientas.firstElementChild.cloneNode(true);
        const numero = indice + 1;
        const valor = unidad.querySelector('[data-valor-dato]');
        valor.id = 'valorDato' + numero;
        unidad.querySelector('[data-valor-etiqueta]').htmlFor = valor.id;
        unidad.querySelector('[data-codigo]').value = '';
        unidad.querySelector('[data-talla]').value = '';
        conectarUnidad(unidad, numero);
        datosHerramientas.append(unidad);
      }

      Array.from(datosHerramientas.children).forEach((unidad, indice) => {
        unidad.hidden = indice >= cantidad;
        unidad.querySelectorAll('input, select').forEach(campo => campo.disabled = unidad.hidden);
      });
    };
    cantidadHerramientas.addEventListener('input', ajustarUnidades);
    ajustarUnidades();
  }

  let guardandoHerramientas = false;
  formHerramienta.addEventListener('submit', async (evento) => {
    if (evento.defaultPrevented) return;
    evento.preventDefault();
    if (guardandoHerramientas) return;
    if (tipoDatoHerramienta.value === 'pendiente') {
      mostrarAvisoHerramienta('Elige si quieres conservar el código o la talla.');
      return;
    }

    if (formHerramienta.elements.fotoH.files[0]?.size > 2 * 1024 * 1024) {
      mostrarAvisoHerramienta('Sube una foto de hasta 2 MB.');
      return;
    }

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