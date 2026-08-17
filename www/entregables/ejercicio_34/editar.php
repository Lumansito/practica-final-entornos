<?php
require_once 'proteger.php';
require_once 'conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $producto = trim($_POST['producto'] ?? '');
    $precio   = trim($_POST['precio'] ?? '');

    if ($id > 0 && $producto !== '' && is_numeric($precio) && (float)$precio >= 0) {
        $conn = conectar();
        $stmt = mysqli_prepare($conn, "UPDATE catalogo SET producto = ?, precio = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'sdi', $producto, (float)$precio, $id);
        $exito = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}

$fila = null;
if ($id > 0 && !$exito) {
    $conn = conectar();
    $stmt = mysqli_prepare($conn, "SELECT producto, precio FROM catalogo WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

if (!$fila && !$exito) {
    header('Location: listado.php');
    exit;
}

$producto = $exito ? '' : $fila['producto'];
$precio   = $exito ? '' : $fila['precio'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar - ABM</title>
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
            <h1 class="h4 mb-3">Editar producto</h1>

            <?php if ($exito): ?>
                <div class="alert alert-success">Producto actualizado correctamente.</div>
            <?php endif; ?>

            <?php if (!$exito): ?>
                <form method="post" action="editar.php">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <div class="mb-3">
                        <label for="producto" class="form-label">Producto</label>
                        <input type="text" class="form-control" id="producto" name="producto"
                               value="<?php echo htmlspecialchars($producto); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" min="0" class="form-control"
                               id="precio" name="precio" value="<?php echo htmlspecialchars($precio); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Actualizar</button>
                </form>
            <?php else: ?>
                <a href="listado.php" class="btn btn-primary w-100">Ir al listado</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>