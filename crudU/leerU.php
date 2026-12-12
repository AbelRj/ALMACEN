<?php
// Consulta de usuarios
$sentenciaUsuario = $conexion->prepare("
    SELECT u.id, p.nombre_apellido,p.fecha_nacimiento,  u.nombre_usuario, p.cargo, p.email, p.foto_mime, p.estado, f.nombre_fabrica
    FROM usuarios u JOIN personal p ON p.id = u.personal_id
    LEFT JOIN fabricas f ON p.fabrica_id = f.id
");
$sentenciaUsuario->execute();
$usuarios = $sentenciaUsuario->fetchAll(PDO::FETCH_ASSOC);


/*TRAER DATOS MEDIANTE EL ID DEL USUARIO*/
$esEdicion = false;
$usuarioActual = null;

if (isset($_GET['id'])) {
    $esEdicion = true;
    $idEditar = $_GET['id'];

    $consulta = $conexion->prepare("
              SELECT u.id, p.nombre_apellido, p.fecha_nacimiento, u.nombre_usuario, p.email, p.fabrica_id, p.telefono, p.cargo, p.redes_sociales, p.foto_mime, p.estado, f.nombre_fabrica
              FROM usuarios u JOIN personal p ON p.id = u.personal_id
              LEFT JOIN fabricas f ON p.fabrica_id = f.id
              WHERE u.id = :id
          ");
    $consulta->bindParam(':id', $idEditar);
    $consulta->execute();
    $usuarioActual = $consulta->fetch(PDO::FETCH_ASSOC);
}
