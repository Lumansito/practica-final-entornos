<?php
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($_POST['nombre'] === '') $errores[] = 'El nombre es obligatorio.';
    if ($_POST['correo'] === '') $errores[] = 'El correo es obligatorio.';
    if ($_POST['edad'] === '')   $errores[] = 'La edad es obligatoria.';
    if ($_POST['ciudad'] === '') $errores[] = 'La ciudad es obligatoria.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta - Validación</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 640px;">
            <h1 class="h4 mb-3">Encuesta</h1>

            <?php if ($errores): ?>
                <div class="alert alert-danger">
                    <strong>Corregí los siguientes campos:</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach ($errores as $e): ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="encuesta.php">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre"
                           value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo"
                           value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad"
                           value="<?php echo htmlspecialchars($_POST['edad'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <select class="form-select" id="ciudad" name="ciudad">
                        <option value="">Elegí una opción</option>
                        <?php foreach (['buenos-aires' => 'Buenos Aires', 'cordoba' => 'Córdoba', 'rosario' => 'Rosario'] as $val => $txt): ?>
                            <option value="<?php echo $val; ?>" <?php echo (($_POST['ciudad'] ?? '') === $val) ? 'selected' : ''; ?>>
                                <?php echo $txt; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="comentarios" class="form-label">Comentarios</label>
                    <textarea class="form-control" id="comentarios" name="comentarios"
                              rows="3"><?php echo htmlspecialchars($_POST['comentarios'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Enviar</button>
            </form>
        </div>
    </div>
</body>
</html>