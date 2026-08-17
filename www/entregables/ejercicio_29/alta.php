<?php
require_once '../../conexion.php';

$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = trim($_POST['producto'] ?? '');
    $precio   = trim($_POST['precio'] ?? '');

    if ($producto === '') {
        $errores[] = 'El nombre del producto es obligatorio.';
    }
    if ($precio === '' || !is_numeric($precio) || (float)$precio < 0) {
        $errores[] = 'El precio debe ser un número mayor o igual a 0.';
    }

    if (!$errores) {
        // Prepared statement: los valores van como parámetros y el motor los
        // trata como datos, no como código SQL. Evita la inyección.
        $conn = conectar();
        $stmt = mysqli_query($conn, "INSERT INTO catalogo (producto, precio) VALUES ('$producto', '$precio' )");
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de producto</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 480px;">
            <h1 class="h4 mb-3">Alta de producto</h1>

            <?php if ($exito): ?>
                <div class="alert alert-success">Producto guardado correctamente.</div>
            <?php endif; ?>

            <?php if ($errores): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errores as $e): ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="alta.php">
                <div class="mb-3">
                    <label for="producto" class="form-label">Producto</label>
                    <input type="text" class="form-control" id="producto" name="producto"
                           value="<?php echo isset($producto) ? htmlspecialchars($producto) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control"
                           id="precio" name="precio"
                           value="<?php echo isset($precio) ? htmlspecialchars($precio) : ''; ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100">Guardar</button>
            </form>
            <a href="listado.php" class="btn btn-link w-100 mt-2">Ver listado</a>
        </div>
    </div>
</body>
</html>