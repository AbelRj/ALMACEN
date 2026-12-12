<?php
header('Content-Type: text/html; charset=UTF-8');
/*SABER SI HAY INICIO DE SESION EXISTENTE*/
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../sesion.php';
exigirSesionVigente($conexion, 'login.php');
include("crudH/leer.php");
include('crudM/leerM.php');
include('crudU/leerU.php');
include('crudF/leerF.php');

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="img/ellenmoll-transparente.ico" type="image/x-icon" sizes="32x32 192x192">
  <link rel="apple-touch-icon" href="img/ellenmoll-icono-180.png?v=2" sizes="180x180">
  <link rel="manifest" href="manifest.webmanifest?v=2">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="css/datatables.css" />
  <link rel="stylesheet" href="css/datatables.min.css">
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap-icons.css">
  <link rel="stylesheet" href="css/style.css">
  <title>EL´ENMOLL</title>
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><img src="img/logo.png" width="60px" alt=""></a>
        <button class="navbar-toggler" type="button" id="toggleNavbar" aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir o cerrar menú">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <a class="nav-link " aria-current="page" href="index.php">Inicio</a>
            </li>
            <li class="nav-item">
              <a class="nav-link " aria-current="page" href="listaHerramientas.php">Herramientas</a>
            </li>
            <!-- Menú desplegable de fábricas -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="dropdownFabricas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Empresas
              </a>
              <ul class="dropdown-menu" aria-labelledby="dropdownFabricas">

                <?php foreach ($fabricas as $fabricaItem): ?>
                  <?php if (strtolower($fabricaItem['nombre_fabrica']) === 'sin asignacion') continue; ?>
                  <li>
                    <a class="dropdown-item" href="listaHerramientas.php?fabrica=<?= urlencode(mb_strtolower($fabricaItem['nombre_fabrica'])) ?>">
                      <?= htmlspecialchars($fabricaItem['nombre_fabrica'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                  </li>
                <?php endforeach; ?>

                <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] === "administrador"): ?>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li>
                    <a class="dropdown-item" href="listaFabricas.php">Lista de Empresas</a>
                  </li>
                <?php endif; ?>
              </ul>
            </li>
            <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] === "administrador"): ?>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="listaUsuarios.php">Usuarios</a>
              </li>
            <?php endif; ?>
            <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] === "administrador"): ?>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="listaRetiradas.php">Retiradas</a>
              </li>
            <?php endif; ?>
          </ul>

          <ul class="navbar-nav ms-auto flex-column flex-lg-row align-items-start align-items-lg-center gap-lg-2 menu-sesion">
            <li class="nav-item order-1 order-lg-0">
              <span class="navbar-text d-inline-flex align-items-center gap-2 text-break">
                <i class="bi bi-person" aria-hidden="true"></i>
                <?= htmlspecialchars($_SESSION['nombre_apellido'] ?? $_SESSION['usuario'] ?? '', ENT_QUOTES, 'UTF-8') ?>
              </span>
            </li>
            <li class="text-muted d-none d-lg-block" aria-hidden="true">|</li>
            <li class="nav-item">
              <a class="nav-link" href="proceso_envio.php">Proceso de envío</a>
            </li>
            <li class="text-muted d-none d-lg-block" aria-hidden="true">|</li>
            <li class="nav-item me-lg-4 order-2 order-lg-0">
              <a class="nav-link d-flex align-items-center gap-2" href="./cerrarSesion.php" title="Cerrar sesión" aria-label="Cerrar sesión">
                <i class="bi bi-box-arrow-right fs-5" aria-hidden="true"></i>
                <span class="d-lg-none">Cerrar sesión</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <div class="container shadow rounded bg-white p-2 mt-5">
    <?php
    $paginaActual = basename($_SERVER['PHP_SELF']);
    $titulo = 'Listado de herramientas';

    if ($paginaActual === 'index.php') {
      $titulo = 'Estadísticas';
    } elseif ($paginaActual === 'proceso_envio.php') {
      $titulo = 'Proceso de envío de herramientas';
    } elseif ($paginaActual === 'formularioHerramienta.php') {
      $titulo = isset($_GET['id']) ? 'Editar herramienta' : 'Agregar herramienta';
    } elseif ($paginaActual === 'formularioUsuario.php') {
      $titulo = isset($_GET['id']) ? 'Editar usuario' : 'Agregar usuario';
    } elseif ($paginaActual === 'formularioFabrica.php') {
      $titulo = isset($_GET['id']) ? 'Editar fábrica' : 'Agregar fábrica';
    } elseif ($paginaActual === 'listaFabricas.php') {
      $titulo = 'Listado de fábricas';
    } elseif ($paginaActual === 'movimientos.php') {
      if (isset($_GET['id'])) {
        $titulo = 'Movimiento de herramienta';
      } elseif (isset($_GET['fabrica']) && $_GET['fabrica'] !== '') {
        $titulo = 'Movimientos - ' . mb_convert_case($_GET['fabrica'], MB_CASE_TITLE, 'UTF-8');
      } else {
        $titulo = 'Movimientos de herramientas';
      }
    } elseif ($paginaActual === 'verUsuario.php') {
      $titulo = 'Detalle del usuario';
    } elseif ($paginaActual === 'listaUsuarios.php') {
      $titulo = 'Listado de usuarios';
    } elseif ($paginaActual === 'listaHerramientas.php' && isset($_GET['fabrica']) && $_GET['fabrica'] !== '') {
      $titulo = 'Listado de herramientas - ' . mb_convert_case($_GET['fabrica'], MB_CASE_TITLE, 'UTF-8');
    }elseif ($paginaActual === 'listaRetiradas.php') {
      $titulo = 'Herramientas Eliminadas';
    }
    ?>

    <h2 class="mb-4 text-center"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h2>

    <?php
    if (
      $paginaActual === 'listaUsuarios.php' &&
      isset($_SESSION["rol"]) &&
      $_SESSION["rol"] === "administrador"
    ) {
      echo '<a href="formularioUsuario.php"><button type="button" class="btn btn-dark">Agregar Usuario</button></a>';
    } elseif (
      $paginaActual === 'listaHerramientas.php' &&
      (!isset($_GET['fabrica']) || $_GET['fabrica'] === '') &&
      isset($_SESSION["rol"]) &&
      $_SESSION["rol"] === "administrador"
    ) {
      echo '<a href="formularioHerramienta.php"><button type="button" class="btn btn-dark">Agregar Herramienta</button></a>';
    } elseif (
      $paginaActual === 'listaFabricas.php' &&
      isset($_SESSION["rol"]) &&
      $_SESSION["rol"] === "administrador"
    ) {
      echo '<a href="formularioFabrica.php"><button type="button" class="btn btn-dark">Agregar Fábrica</button></a>';
    }
    ?>