<?php
require_once '../../conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = '';

if ($id > 0) {
    $conn = conectar();
    $stmt = mysqli_prepare($conn, "SELECT producto, precio FROM catalogo WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$fila) {
        die('Producto no encontrado.');
    }
    $producto = $fila['producto'];
    $precio   = $fila['precio'];
} else {
    die('ID inválido.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 480px;">
            <h1 class="h4 mb-3">Editar producto</h1>
            <form action="actualizar.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="mb-3">
                    <label for="producto" class="form-label">Producto</label>
                    <input type="text" class="form-control" id="producto" name="producto"
                           value="<?php echo htmlspecialchars($producto); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control"
                           id="precio" name="precio" value="<?php echo htmlspecialchars($precio); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Actualizar</button>
            </form>
            <a href="editar.php" class="btn btn-link w-100 mt-2">Volver</a>
        </div>
    </div>
</body>
</html>