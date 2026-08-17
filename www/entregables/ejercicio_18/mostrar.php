<?php
$comentario = isset($_POST['comentario']) ? $_POST['comentario'] : '';
$mostrado = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mostrado = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanitizar para mostrar</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 640px;">
            <h1 class="h4 mb-3">Comentario</h1>

            <form method="post" action="mostrar.php">
                <label for="comentario" class="form-label">Escribí un comentario</label>
                <textarea class="form-control mb-3" id="comentario" name="comentario"
                          rows="3"><?php echo htmlspecialchars($comentario); ?></textarea>
                <button type="submit" class="btn btn-primary w-100">Mostrar</button>
            </form>

            <?php if ($mostrado): ?>
                <hr>
                <h2 class="h5">Sin escapar (VULNERABLE a XSS)</h2>
                <div class="alert alert-danger">
                    <?php echo $comentario; ?>
                </div>

                <h2 class="h5 mt-3">Escapado con htmlspecialchars (seguro)</h2>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($comentario); ?>
                </div>
                <p class="text-muted small mb-0">
                    Si escribís <code>&lt;script&gt;alert("hack")&lt;/script&gt;</code> y lo mostrás sin escapar,
                    el navegador lo ejecuta. Con <code>htmlspecialchars</code> se ve como texto plano.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>