<?php
include '../config/conexion.php';

$id        = $_GET['id'];
$sql       = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$p         = mysqli_fetch_assoc($resultado);

if (!$p) {
    header("Location: listar_productos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Producto - Marroco</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">🐻 Marroco</a>
            <a href="listar_productos.php" class="btn btn-outline-light btn-sm">← Volver</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">✏️ Editar producto</h5>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($p['imagen'])): ?>
                            <div class="text-center mb-3">
                                <p class="text-muted small mb-1">Imagen actual:</p>
                                <img src="../uploads/<?= $p['imagen'] ?>"
                                    style="height:150px; object-fit:cover; border-radius:8px;">
                            </div>
                        <?php endif; ?>

                        <form action="actualizar_producto.php" method="POST" enctype="multipart/form-data">

                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="imagen_anterior" value="<?= $p['imagen'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Nombre del producto</label>
                                <input type="text" name="nombre" class="form-control"
                                    value="<?= htmlspecialchars($p['nombre']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($p['descripcion']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Precio ($)</label>
                                <input type="number" name="precio" class="form-control"
                                    step="0.01" min="0" value="<?= $p['precio'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nueva imagen <span class="text-muted small">(opcional)</span></label>
                                <input type="file" name="imagen" class="form-control" accept="image/*">
                                <small class="text-muted">Déjalo vacío para mantener la imagen actual</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning">💾 Guardar cambios</button>
                                <a href="listar_productos.php" class="btn btn-outline-secondary">Cancelar</a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>