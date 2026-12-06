  <!-- MODAL DE CONFIRMACIÓN DE EXITO -->
  <?php include("modal/modalExito.php"); ?>
  <!-- Modal de advertencia -->
  <?php include("modal/modalAdvertencia.php"); ?>
  <!-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN -->
  <?php include("modal/modalEliminacionExitosa.php"); ?>
  <?php include("modal/modalEliminacion.php"); ?>
  </div>
  <!-- jQuery (requerido por DataTables) -->
  <script src="js/jquery.min.js"></script>
  <!-- DataTables JS -->
  <script src="js/datatables.js"></script>
  <script src="js/datatables.min.js"></script>
  <!-- Bootstrap 5 JS -->
  <script src="js/bootstrap.bundle.min.js"></script>

  <script>
    //Para que aparesca el input si hacen click en persona externa, tambien para ver si el usuario es administrador
    //el texto proceso cambia a enviado pero si es supervisor se mantiene en pendiente
    const ROL_USUARIO = "<?= $_SESSION['rol'] ?? '' ?>";
    document.addEventListener('DOMContentLoaded', function() {
      const selectDestino = document.querySelector('[name="destino_id"]');
      const campoEnviadoA = document.getElementById('campoEnviadoA');
      const inputProceso = document.querySelector('[name="proceso"]');

      // Validar si existen los elementos antes de trabajar con ellos
      if (selectDestino && campoEnviadoA && inputProceso) {
        selectDestino.addEventListener('change', function() {
          const textoSeleccionado = this.options[this.selectedIndex].text.toLowerCase().trim();

          if (textoSeleccionado === 'persona externa') {
            campoEnviadoA.style.display = 'block';

            if (ROL_USUARIO === 'administrador') {
              inputProceso.value = 'enviado';
            } else {
              inputProceso.value = 'pendiente';
            }
          } else {
            campoEnviadoA.style.display = 'none';
            inputProceso.value = 'pendiente';
          }
        });
      }
    });


    //Para que aparesca el menu y oculte el menu cuando este en responsive
    document.addEventListener("DOMContentLoaded", function() {
      const toggleBtn = document.getElementById("toggleNavbar");
      const navbarMenu = document.getElementById("navbarNav");

      toggleBtn.addEventListener("click", function() {
        navbarMenu.classList.toggle("show");
      });
    });


    // Configuración general para tablas DataTables con scroll y traducción
    $(document).ready(function() {

      const opcionesComun = (idTabla, contenedorId) => ({
        scrollX: true,
        language: {
          url: 'js/lenguaje.js'
        },
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50, 100],
        initComplete: function() {
          document.getElementById(contenedorId).style.visibility = "visible";
        }
      });

      function iniciarTablaConNombreFijo(selector, opciones) {
        const tabla = $(selector);
        if (!tabla.length) return;

        const pantallaMovil = window.matchMedia('(max-width: 768px)');
        const datos = tabla.DataTable({
          ...opciones,
          scrollX: true,
          fixedColumns: { start: pantallaMovil.matches ? 1 : 0 },
        });

        pantallaMovil.addEventListener('change', (evento) => {
          datos.fixedColumns().start(evento.matches ? 1 : 0);
        });
      }


      function initTablaHerramientas() {

        var mobile = window.innerWidth <= 768;
        const anchoCodigo = document.querySelector('#tablaHerramientas .col-codigo-herramienta')
          ? (mobile ? '150px' : '140px')
          : '90px';

        $('#tablaHerramientas').DataTable({

          scrollX: mobile,
          scrollCollapse: true,
          autoWidth: false,

          fixedColumns: mobile ? {
            start: 1
          } : false,

          language: {
            url: 'js/lenguaje.js'
          },

          pageLength: 5,

          lengthMenu: [5, 10, 25, 50, 100],

          columnDefs: [
            { targets: '.col-talla', width: '56px' },
            { targets: '.col-foto', width: '62px', orderable: false },
            { targets: '.col-acciones', width: '152px', orderable: false },
            {
              targets: 0,
              width: mobile ? "150px" : "200px"
            },
            {
              targets: 1,
              width: "350px"
            },
            {
              targets: 3,
              width: anchoCodigo
            },
            {
              targets: 5,
              width: "132px"
            }
          ],


          drawCallback: function() {

            var w1 = mobile ? "150px" : "200px";

            var wrap = {
              "white-space": "normal",
              "word-break": "break-word",
              "overflow-wrap": "anywhere"
            };


            // Primera columna
            $('#tablaHerramientas th:nth-child(1), #tablaHerramientas td:nth-child(1)')
              .css($.extend({
                "width": w1,
                "min-width": w1,
                "max-width": w1
              }, wrap));


            // Segunda columna
            $('#tablaHerramientas th:nth-child(2), #tablaHerramientas td:nth-child(2)')
              .css($.extend({
                "width": "350px",
                "min-width": "350px",
                "max-width": "350px"
              }, wrap));


            // Tercera columna
            $('#tablaHerramientas th:nth-child(4), #tablaHerramientas td:nth-child(4)')
              .css($.extend({
                "width": anchoCodigo,
                "min-width": anchoCodigo,
                "max-width": anchoCodigo
              }, wrap));


            // Cuarta columna
            $('#tablaHerramientas th:nth-child(6), #tablaHerramientas td:nth-child(6)')
              .css($.extend({
                "width": "132px",
                "min-width": "132px",
                "max-width": "132px"
              }, wrap));


            // Obliga a mantener los tamaños
            $('#tablaHerramientas')
              .css({
                "table-layout": "fixed"
              });

          },


          initComplete: function() {

            document.getElementById('contenedorHerramientas')
              .style.visibility = "visible";

          }

        });

      }

      if ($('#tablaHerramientas').length) {
        initTablaHerramientas();
        var eraMobileH = window.innerWidth <= 768;
        $(window).on('resize.tablaH', function() {
          var ahoraMobileH = window.innerWidth <= 768;
          if (ahoraMobileH !== eraMobileH) {
            eraMobileH = ahoraMobileH;
            $('#tablaHerramientas').DataTable().destroy();
            initTablaHerramientas();
          }
        });
      }

      iniciarTablaConNombreFijo('#tablaUsuarios', {
        autoWidth: false,
        language: {
          url: 'js/lenguaje.js'
        },
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50, 100],
        columnDefs: [{ targets: '.col-foto', width: '62px', orderable: false }, { targets: 6, width: '152px', orderable: false }, {
            targets: 0,
            width: "150px",
            createdCell: function(td) {
              $(td).css({
                "width": "150px",
                "min-width": "150px",
                "max-width": "150px",
                "white-space": "normal",
                "word-break": "break-word",
                "overflow-wrap": "anywhere"
              });
            }
          },
          {
            targets: 2,
            width: "100px",
            createdCell: function(td) {
              $(td).css({
                "width": "100px",
                "min-width": "100px",
                "max-width": "100px",
                "white-space": "normal",
                "word-break": "break-word",
                "overflow-wrap": "anywhere"
              });
            }
          },
          {
            targets: 3,
            width: "150px",
            createdCell: function(td) {
              $(td).css({
                "width": "150px",
                "min-width": "150px",
                "max-width": "150px",
                "white-space": "normal",
                "word-break": "break-word",
                "overflow-wrap": "anywhere"
              });
            }
          },
          {
            targets: 4,
            width: "120px",
            createdCell: function(td) {
              $(td).css({
                "width": "120px",
                "min-width": "120px",
                "max-width": "120px",
                "white-space": "normal",
                "word-break": "break-word",
                "overflow-wrap": "anywhere"
              });
            }
          }
        ],
        initComplete: function() {
          document.getElementById('contenedorUsuarios').style.visibility = "visible";
        }
      });
      iniciarTablaConNombreFijo('#tablaFabricas', opcionesComun('#tablaFabricas', 'contenedorFabricas'));
      iniciarTablaConNombreFijo('#tablaMovimientos', opcionesComun('#tablaMovimientos', 'contenedorMovimientos'));

    });


    //Validacion formulario usuarios
    const campoCorreoUsuario = document.querySelector('#formUsuario #emailU');
    const modalAdvertencia = document.getElementById('modalError');
    const cuerpoAdvertencia = modalAdvertencia.querySelector('.modal-body');
    const mensajeCamposIncompletos = cuerpoAdvertencia.textContent.trim();

    function mostrarAdvertenciaUsuario(mensaje) {
      cuerpoAdvertencia.textContent = mensaje;
      bootstrap.Modal.getOrCreateInstance(modalAdvertencia).show();
    }

    if (campoCorreoUsuario?.dataset.errorCorreo) {
      document.addEventListener('DOMContentLoaded', () => {
        mostrarAdvertenciaUsuario(campoCorreoUsuario.dataset.errorCorreo);
        const url = new URL(window.location.href);
        url.searchParams.delete('errorCorreo');
        window.history.replaceState({}, document.title, url);
      });
    }

    const formularioUsuario = document.getElementById('formUsuario');
    let guardandoUsuario = false;

    formularioUsuario?.addEventListener('submit', async function(e) {
      e.preventDefault();
      if (guardandoUsuario) return;
      const nombreyA = document.querySelector('input[name="nombreyapellidoU"]').value.trim();
      const fechaU = document.querySelector('input[name="fechaU"]').value.trim();
      const nombreU = document.querySelector('input[name="nombreU"]').value.trim();
      const passwordU = document.querySelector('input[name="passwordU"]').value;
      const emailU = campoCorreoUsuario.value.trim();
      const fabricaU = document.querySelector('select[name="fabricaU"]').value;
      const rolU = document.querySelector('select[name="rolU"]').value;

      const esEdicion = <?= $esEdicion ? 'true' : 'false' ?>;
      if (/[\s\p{Z}]/u.test(passwordU)) {
        mostrarAdvertenciaUsuario('La contraseña no puede contener espacios.');
        return;
      }

      const faltaPassword = !passwordU && !esEdicion;

      if (
        !nombreyA ||
        !fechaU ||
        !nombreU ||
        faltaPassword ||
        !emailU ||
        !fabricaU ||
        rolU === "Seleccionar"
      ) {
        mostrarAdvertenciaUsuario(mensajeCamposIncompletos);
        return;
      }
      if (campoCorreoUsuario.validity.typeMismatch) {
        mostrarAdvertenciaUsuario('Ingresa un correo electrónico válido.');
        return;
      }

      if (formularioUsuario.elements.fotoU.files[0]?.size > 2 * 1024 * 1024) {
        mostrarAdvertenciaUsuario('Sube una foto de hasta 2 MB.');
        return;
      }

      const botonGuardar = e.submitter ?? formularioUsuario.querySelector('button[type="submit"]');
      const datos = new FormData(formularioUsuario, botonGuardar);
      guardandoUsuario = true;
      botonGuardar.disabled = true;

      try {
        const respuesta = await fetch(formularioUsuario.action, {
          method: 'POST',
          headers: { Accept: 'application/json' },
          body: datos,
        });
        if (respuesta.status === 422 && respuesta.headers.get('Content-Type')?.startsWith('application/json')) {
          const { mensaje, campo } = await respuesta.json();
          if (typeof mensaje !== 'string' || !mensaje) throw new Error('No se recibió el aviso.');

          const campoParaCorregir = formularioUsuario.elements.namedItem(campo);
          modalAdvertencia.addEventListener('hidden.bs.modal', () => campoParaCorregir?.focus(), { once: true });
          mostrarAdvertenciaUsuario(mensaje);
          return;
        }
        if (!respuesta.ok || !respuesta.redirected) {
          throw new Error('No se confirmó el guardado del usuario.');
        }

        window.location.assign(respuesta.url);
      } catch {
        mostrarAdvertenciaUsuario('Guardado sin confirmar. Revisa la lista de usuarios.');
      } finally {
        guardandoUsuario = false;
        botonGuardar.disabled = false;
      }
    });


    //Validadion herramientas
    document.querySelector("#formHerramienta")?.addEventListener("submit", function(e) {
      const nombre = this.elements.nombreH;
      const descripcion = this.elements.descripcionH;
      const cantidad = this.elements.cantidadH;
      nombre.value = nombre.value.trim();
      descripcion.value = descripcion.value.trim();
      const estado = document.querySelector('select[name="estadoH"]').value;
      const fabrica = this.elements.fabricaH;

      if (
        !nombre.value ||
        !descripcion.value ||
        (cantidad && !cantidad.value) ||
        !['operativa', 'inoperativa'].includes(estado) ||
        (fabrica && !fabrica.value)
      ) {
        e.preventDefault();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalError')).show();
      } else if (cantidad && !cantidad.validity.valid) {
        e.preventDefault();
        mostrarAvisoHerramienta('Ingresa una cantidad entera entre 1 y 200.');
      }
    });

    // Toggle mostrar/ocultar contraseña (genérico para cualquier página)
    document.querySelectorAll('[id^="togglePassword"]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const inputGroup = btn.closest('.input-group');
        const input = inputGroup ? inputGroup.querySelector('input') : null;
        if (!input) return;
        input.setAttribute('type', input.type === 'password' ? 'text' : 'password');
        const icon = btn.querySelector('i');
        if (icon) {
          icon.classList.toggle('bi-eye');
          icon.classList.toggle('bi-eye-slash');
        }
      });
    });

    //Validacion fabricas
    document.querySelector("#formFabrica")?.addEventListener("submit", function(e) {
      const nombre = document.querySelector('input[name="nombreF"]').value.trim();
      const lugar = document.querySelector('input[name="lugarF"]').value.trim();

      if (
        !nombre ||
        !lugar
      ) {
        e.preventDefault();
        const modal = new bootstrap.Modal(document.getElementById('modalError'));
        modal.show();
      }
    });
  </script>


  </body>

  </html>