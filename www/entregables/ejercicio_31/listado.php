<?php
require_once '../../conexion.php';
$conn = conectar();

$porPagina = 5;
$pag       = isset($_GET['pag']) ? max(1, (int)$_GET['pag']) : 1;
$inicio    = ($pag - 1) * $porPagina;

$totalRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM catalogo");
$total    = (int)mysqli_fetch_assoc($totalRes)['total'];
$totalPag = max(1, (int)ceil($total / $porPagina));

$productos = [];
$stmt = mysqli_prepare($conn, "SELECT producto, precio FROM catalogo ORDER BY producto LIMIT ? OFFSET ?");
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
    <title>Listado paginado</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <h1 class="h4 mb-3">Catálogo de productos</h1>
            <p class="text-muted">Página <?php echo $pag; ?> de <?php echo $totalPag; ?> (<?php echo $total; ?> productos)</p>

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