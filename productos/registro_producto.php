<?php include '../config/conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Producto - Minimarket</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php"> 🐻 Marroco</a>
        <a href="listar_productos.php" class="btn btn-outline-light btn-sm">Ver productos</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">🧥 Registrar nuevo producto</h5>
                </div>
                <div class="card-body">

                    <form action="guardar_producto.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Nombre del producto</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Marca de la prenda" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Descripción breve..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" name="precio" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Imagen del producto</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*">
                            <small class="text-muted">Formatos: JPG, PNG, WEBP</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">✅ Guardar producto</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>