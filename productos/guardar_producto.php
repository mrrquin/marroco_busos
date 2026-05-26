<?php
include '../config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre      = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio      = floatval($_POST['precio']);
    $imagen      = "";

    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $extension  = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_img = uniqid("prod_") . "." . $extension;
        $destino    = "../uploads/" . $nombre_img;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            $imagen = $nombre_img;
        }
    }

    // --- Insertar en BD ---
    $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen)
            VALUES ('$nombre', '$descripcion', '$precio', '$imagen')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: listar_productos.php?ok=1");
    } else {
        echo "Error al guardar: " . mysqli_error($conexion);
    }

} else {
    header("Location: registro_producto.php");
}
?>