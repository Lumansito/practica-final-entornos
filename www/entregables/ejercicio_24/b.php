<?php
session_start();
$visitas = isset($_SESSION['visitas']) ? $_SESSION['visitas'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página B</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4 text-center" style="max-width: 420px; margin: auto;">
            <h1 class="h4 mb-3">Página B</h1>
            <p>Total de visitas registradas a la página A: <strong><?php echo $visitas; ?></strong></p>
            <a href="a.php" class="btn btn-primary w-100">Ir a A</a>
        </div>
    </div>
</body>
</html>