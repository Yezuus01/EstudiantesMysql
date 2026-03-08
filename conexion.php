<?php
$servidor = "localhost";
$usuario = "root";       
$contraseña = "";        
$baseDatos = "udesdb"; 

$conectar = mysqli_connect($servidor, $usuario, $contraseña, $baseDatos);

if (!$conectar) {
    die("Error en la conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conectar, "utf8");

// echo("Se conectó a la BD correctamente <br>");
?>