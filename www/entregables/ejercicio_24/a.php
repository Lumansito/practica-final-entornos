<?php
session_start();
$_SESSION['visitas'] = isset($_SESSION['visitas']) ? $_SESSION['visitas'] + 1 : 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página A</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4 text-center" style="max-width: 420px; margin: auto;">
            <h1 class="h4 mb-3">Página A</h1>
            <p>Entraste a esta página <strong><?php echo $_SESSION['visitas']; ?></strong> veces.</p>
            <div class="d-flex gap-2">
                <a href="a.php" class="btn btn-primary flex-fill">Recargar A</a>
                <a href="b.php" class="btn btn-secondary flex-fill">Ir a B</a>
            </div>
        </div>
    </div>
</body>
</html>