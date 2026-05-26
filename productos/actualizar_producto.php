<?php
include '../config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id          = $_POST['id'];
    $nombre      = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio      = floatval($_POST['precio']);
    $imagen      = $_POST['imagen_anterior'];

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {

        $extension  = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_img = uniqid("prod_") . "." . $extension;
        $destino    = "../uploads/" . $nombre_img;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {

            if (!empty($_POST['imagen_anterior'])) {
                $ruta_anterior = "../uploads/" . $_POST['imagen_anterior'];
                if (file_exists($ruta_anterior)) {
                    unlink($ruta_anterior);
                }
            }
            $imagen = $nombre_img;
        }
    }

    $sql = "UPDATE productos
            SET nombre      = '$nombre',
                descripcion = '$descripcion',
                precio      = '$precio',
                imagen      = '$imagen'
            WHERE id = $id";

    if (mysqli_query($conexion, $sql)) {
        header("Location: listar_productos.php?editado=1");
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }

} else {
    header("Location: listar_productos.php");
}
?>