<?php
require_once '../../conexion.php';
$conn = conectar();

$productos = [];
$res = mysqli_query($conn, "SELECT producto, precio FROM catalogo ORDER BY producto");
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
    <title>Listado de productos</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <h1 class="h4 mb-3">Catálogo de productos</h1>
            <table class="table table-striped">
                <thead>
                    <tr><th>Producto</th><th class="text-end">Precio</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['producto']); ?></td>
                            <td class="text-end">$<?php echo number_format((float)$p['precio'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$productos): ?>
                        <tr><td colspan="2" class="text-muted text-center">Sin productos.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>