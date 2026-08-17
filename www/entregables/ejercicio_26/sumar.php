<?php
session_start();
$_SESSION['total'] = isset($_SESSION['total']) ? (float)$_SESSION['total'] : 0.0;
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reiniciar'])) {
        $_SESSION['total'] = 0.0;
        $mensaje = 'Total reiniciado.';
    } elseif (isset($_POST['valor']) && is_numeric($_POST['valor'])) {
        $_SESSION['total'] += (float)$_POST['valor'];
        $mensaje = 'Valor sumado al total.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acumulador en sesión</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 420px; margin: auto;">
            <h1 class="h4 mb-3">Acumulador</h1>

            <?php if ($mensaje): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>

            <p class="fs-4">Total actual: <strong>$<?php echo number_format($_SESSION['total'], 2); ?></strong></p>

            <form method="post" action="sumar.php" class="d-flex gap-2 mb-2">
                <input type="number" step="0.01" class="form-control" name="valor"
                       placeholder="Monto a sumar">
                <button type="submit" class="btn btn-primary text-nowrap">Sumar</button>
            </form>

            <form method="post" action="sumar.php">
                <button type="submit" name="reiniciar" value="1" class="btn btn-outline-danger w-100">Reiniciar</button>
            </form>
        </div>
    </div>
</body>
</html>