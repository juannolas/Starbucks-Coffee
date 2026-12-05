<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "starbucksdanna507";

$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}
?>