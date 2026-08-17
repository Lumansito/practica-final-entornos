<?php
// Borrar la cookie 'tema' seteándola con una fecha en el pasado.
$borrada = setcookie('tema', '', time() - 3600, '/');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrar cookie</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4 text-center" style="max-width: 420px; margin: auto;">
            <h1 class="h4 mb-3">Borrar cookie de tema</h1>
            <?php if ($borrada): ?>
                <div class="alert alert-success">La cookie <code>tema</code> fue eliminada.</div>
            <?php else: ?>
                <div class="alert alert-warning">No se pudo borrar la cookie (¿ya fue eliminada?).</div>
            <?php endif; ?>
            <a href="../ejercicio_22/tema.php" class="btn btn-primary w-100">Ir al selector de tema</a>
        </div>
    </div>
</body>
</html>