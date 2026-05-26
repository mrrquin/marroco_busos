<?php
$host     = "localhost";
$usuario  = "root";
$password = "";           // En XAMPP por defecto está vacío
$base     = "minimarket_db";

$conexion = mysqli_connect($host, $usuario, $password, $base);

if (!$conexion) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}
?>