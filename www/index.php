<?php
$titulo = 'Inicio - Práctica PHP';
$productos = [];
$errorBd = '';

require_once 'conexion.php';
try {
    $conn = conectar();
    $res = mysqli_query($conn, "SELECT producto, precio FROM catalogo ORDER BY producto");
    if ($res) {
        while ($f = mysqli_fetch_assoc($res)) {
            $productos[] = $f;
        }
    }
    mysqli_close($conn);
} catch (Throwable $e) {
    $errorBd = $e->getMessage();
}

include 'assets/plantilla.php';
?>

<h1 class="h3 mb-4">Bienvenido a la Práctica Final</h1>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Estado de la base de datos</h5>
                <?php if ($errorBd): ?>
                    <div class="alert alert-danger mb-0"><?php echo htmlspecialchars($errorBd); ?></div>
                <?php else: ?>
                    <div class="alert alert-success mb-0">
                        Conexión a MySQL OK. La tabla <code>catalogo</code> de la BD <code>Compras</code> tiene
                        <strong><?php echo count($productos); ?></strong> productos.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Catálogo (prueba de lectura)</h5>
                <?php if (!$errorBd && $productos): ?>
                    <table class="table table-sm table-striped mb-0">
                        <thead><tr><th>Producto</th><th class="text-end">Precio</th></tr></thead>
                        <tbody>
                        <?php foreach ($productos as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['producto']); ?></td>
                                <td class="text-end">$<?php echo number_format((float)$p['precio'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted mb-0">Sin datos para mostrar.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<h2 class="h5 mt-4">Entregables</h2>
<ul class="list-group">
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ejercicios resueltos (por carpeta)
        <a class="btn btn-sm btn-primary" href="/entregables/" target="_blank">Abrir</a>
    </li>
</ul>

<h2 class="h5 mt-4">Ejercicios próximos</h2>
<ul class="list-group">
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ej. 1 - Estilos CSS con cookies
        <span class="badge text-bg-secondary">pendiente</span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ej. 2 - Cookie contador de visitas
        <span class="badge text-bg-secondary">pendiente</span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ej. 3 - Cookie con nombre de usuario
        <span class="badge text-bg-secondary">pendiente</span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ej. 4 - Periódico con titular en cookie
        <span class="badge text-bg-secondary">pendiente</span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ej. 5 - Variables de sesión
        <span class="badge text-bg-secondary">pendiente</span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        Ej. 7 - Carrito de compras con BD
        <span class="badge text-bg-secondary">pendiente</span>
    </li>
</ul>

<?php include 'assets/pie.php'; ?>
