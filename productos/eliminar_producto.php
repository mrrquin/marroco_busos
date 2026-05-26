<?php
include '../config/conexion.php';

$id = $_GET['id'];

$sql       = "SELECT imagen FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$p         = mysqli_fetch_assoc($resultado);

if (!empty($p['imagen'])) {
    $ruta = "../uploads/" . $p['imagen'];
    if (file_exists($ruta)) {
        unlink($ruta);
    }
}

$sql = "DELETE FROM productos WHERE id = $id";
mysqli_query($conexion, $sql);

header("Location: listar_productos.php?eliminado=1");
exit();
?>