<?php
$servidor = "localhost";
$baseDeDatos = "ellenmoll";
$usuario = "root";
$contraseña = "";
try {

    $conexion = new PDO("mysql:host=$servidor;dbname=$baseDeDatos;charset=utf8mb4", $usuario, $contraseña);
   

    //echo "conexion realizada";


} catch (Exception $error) {
    echo $error->getMessage();
}
