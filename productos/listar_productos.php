<?php include '../config/conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Marroco</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🐻 Marroco</a>
        <a href="registro_producto.php" class="btn btn-success btn-sm">+ Nuevo producto</a>
    </div>
</nav>

<div class="container">

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Producto guardado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['editado'])): ?>
        <div class="alert alert-info alert-dismissible fade show">
            ✏️ Producto actualizado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['eliminado'])): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            🗑️ Producto eliminado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h4 class="mb-4">Productos registrados</h4>

    <?php
    $sql       = "SELECT * FROM productos ORDER BY fecha_registro DESC";
    $resultado = mysqli_query($conexion, $sql);
    $total     = mysqli_num_rows($resultado);
    ?>

    <?php if ($total === 0): ?>
        <div class="text-center text-muted py-5">
            <p>No hay productos registrados aún.</p>
            <a href="registro_producto.php" class="btn btn-dark">Registrar el primero</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php while ($p = mysqli_fetch_assoc($resultado)): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">

                        <?php if (!empty($p['imagen'])): ?>
                            <img src="../uploads/<?= $p['imagen'] ?>"
                                 class="card-img-top producto-img"
                                 alt="<?= htmlspecialchars($p['nombre']) ?>">
                        <?php else: ?>
                            <div class="sin-imagen d-flex align-items-center justify-content-center text-muted">
                                📷 Sin imagen
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
                            <p class="card-text text-muted small"><?= htmlspecialchars($p['descripcion']) ?></p>
                        </div>

                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-success fs-5">$<?= number_format($p['precio'], 2) ?></span>
                                <small class="text-muted"><?= date('d/m/Y', strtotime($p['fecha_registro'])) ?></small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="editar_producto.php?id=<?= $p['id'] ?>"
                                   class="btn btn-warning btn-sm w-50">
                                    ✏️ Editar
                                </a>
                                <a href="eliminar_producto.php?id=<?= $p['id'] ?>"
                                   class="btn btn-danger btn-sm w-50"
                                   onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                    🗑️ Eliminar
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>