<?php
require_once 'proteger.php';
require_once 'conexion.php';
require_once '../../mail/enviar.php';

$errores = [];
$exito   = false;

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
        $conn = conectar();
        $stmt = mysqli_prepare($conn, "INSERT INTO catalogo (producto, precio) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'sd', $producto, (float)$precio);
        $exito = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // Mail al admin con resumen de la operación (puede fallar en local).
        $cuerpo = "<p>Se dio de alta el producto <strong>" . htmlspecialchars($producto) . "</strong> " .
                  "con precio $" . number_format((float)$precio, 2) . ".</p>";
        enviarCorreo('admin@localhost', '[ABM] Alta de producto', $cuerpo);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta - ABM</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="listado.php">ABM Catálogo</a>
            <div class="d-flex">
                <a class="btn btn-light btn-sm" href="listado.php">Volver</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 480px; margin: auto;">
            <h1 class="h4 mb-3">Nuevo producto</h1>

            <?php if ($exito): ?>
                <div class="alert alert-success">Producto guardado y mail enviado al admin.</div>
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
        </div>
    </div>
</body>
</html>