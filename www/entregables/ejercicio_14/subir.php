<?php
$error = '';
$info  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] === UPLOAD_ERR_NO_FILE) {
        $error = 'No se subió ningún archivo.';
    } elseif ($_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error al subir el archivo (código ' . $_FILES['archivo']['error'] . ').';
    } else {
        $info = $_FILES['archivo'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo subido</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 480px;">
            <h1 class="h4 mb-3">Datos del archivo subido</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($info): ?>
                <ul class="list-group">
                    <li class="list-group-item"><strong>Nombre:</strong> <?php echo htmlspecialchars($info['name']); ?></li>
                    <li class="list-group-item"><strong>Tamaño:</strong> <?php echo number_format($info['size']); ?> bytes</li>
                    <li class="list-group-item"><strong>Tipo MIME:</strong> <?php echo htmlspecialchars($info['type']); ?></li>
                    <li class="list-group-item"><strong>Archivo temporal:</strong> <?php echo htmlspecialchars($info['tmp_name']); ?></li>
                </ul>
            <?php elseif (!$error): ?>
                <p class="text-muted mb-0">Completá el formulario y envialo para ver los datos del archivo.</p>
            <?php endif; ?>

            <a href="subir.html" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</body>
</html>