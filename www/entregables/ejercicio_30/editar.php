<?php
require_once '../../conexion.php';
$conn = conectar();

$productos = [];
$res = mysqli_query($conn, "SELECT id, producto, precio FROM catalogo ORDER BY producto");
if ($res) {
    while ($f = mysqli_fetch_assoc($res)) {
        $productos[] = $f;
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar productos</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <h1 class="h4 mb-3">Administrar productos</h1>
            <table class="table table-striped align-middle">
                <thead>
                    <tr><th>Producto</th><th class="text-end">Precio</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['producto']); ?></td>
                            <td class="text-end">$<?php echo number_format((float)$p['precio'], 2); ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning"
                                   href="form-editar.php?id=<?php echo (int)$p['id']; ?>">Editar</a>
                                <a class="btn btn-sm btn-danger"
                                   href="eliminar.php?id=<?php echo (int)$p['id']; ?>"
                                   onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$productos): ?>
                        <tr><td colspan="3" class="text-muted text-center">Sin productos.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <a href="../ejercicio_29/alta.html" class="btn btn-primary">Nuevo producto</a>
        </div>
    </div>
</body>
</html>