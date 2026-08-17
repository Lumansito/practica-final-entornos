<?php
require_once 'proteger.php';
require_once 'conexion.php';

$porPagina = 5;
$pag       = isset($_GET['pag']) ? max(1, (int)$_GET['pag']) : 1;
$inicio    = ($pag - 1) * $porPagina;

$conn = conectar();

$totalRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM catalogo");
$total    = (int)mysqli_fetch_assoc($totalRes)['total'];
$totalPag = max(1, (int)ceil($total / $porPagina));

$productos = [];
$stmt = mysqli_prepare($conn, "SELECT id, producto, precio FROM catalogo ORDER BY producto LIMIT ? OFFSET ?");
mysqli_stmt_bind_param($stmt, 'ii', $porPagina, $inicio);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($f = mysqli_fetch_assoc($res)) {
    $productos[] = $f;
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado - ABM</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="listado.php">ABM Catálogo</a>
            <div class="d-flex">
                <a class="btn btn-light btn-sm me-2" href="alta.php">Nuevo producto</a>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <h1 class="h4 mb-3">Listado de productos</h1>
            <p class="text-muted">Página <?php echo $pag; ?> de <?php echo $totalPag; ?> (<?php echo $total; ?> productos)</p>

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
                                <a class="btn btn-sm btn-warning" href="editar.php?id=<?php echo (int)$p['id']; ?>">Editar</a>
                                <a class="btn btn-sm btn-danger" href="eliminar.php?id=<?php echo (int)$p['id']; ?>"
                                   onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$productos): ?>
                        <tr><td colspan="3" class="text-muted text-center">Sin productos.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <nav>
                <ul class="pagination">
                    <li class="page-item <?php echo ($pag <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?pag=<?php echo $pag - 1; ?>">Anterior</a>
                    </li>
                    <li class="page-item <?php echo ($pag >= $totalPag) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?pag=<?php echo $pag + 1; ?>">Siguiente</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</body>
</html>