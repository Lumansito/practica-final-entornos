<?php
/*
 * VALIDACIÓN DE SERVIDOR (SIEMPRE OBLIGATORIA)
 * La validación del cliente (atributos HTML5) es solo una ayuda visual:
 *   - Se puede desactivar (el usuario puede mandar el form con JS apagado o
 *     borrando los atributos con DevTools).
 *   - No protege contra bots ni peticiones hechas con herramientas (curl, Postman).
 * Por eso el servidor NUNCA puede confiar en los datos que recibe y debe volver
 * a validar todo antes de procesarlos.
 */
$errores = [];
$v = [
    'nombre'     => '',
    'correo'     => '',
    'edad'       => '',
    'ciudad'     => '',
    'comentarios'=> '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $campo => $_) {
        $v[$campo] = trim($_POST[$campo] ?? '');
    }

    if ($v['nombre'] === '') $errores[] = 'El nombre es obligatorio.';
    if ($v['correo'] === '') $errores[] = 'El correo es obligatorio.';
    if ($v['edad'] === '' || !ctype_digit($v['edad']) || (int)$v['edad'] < 18 || (int)$v['edad'] > 99) {
        $errores[] = 'La edad debe ser un número entre 18 y 99.';
    }
    if ($v['ciudad'] === '') $errores[] = 'La ciudad es obligatoria.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta - Validación completa</title>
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

            <!-- Validación de cliente con atributos HTML5: required, type="email", min, max.
                 El servidor valida igual en el bloque PHP de arriba. -->
            <form method="post" action="encuesta.php">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required
                           value="<?php echo htmlspecialchars($v['nombre']); ?>">
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo" required
                           value="<?php echo htmlspecialchars($v['correo']); ?>">
                </div>

                <div class="mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad"
                           min="18" max="99" required
                           value="<?php echo htmlspecialchars($v['edad']); ?>">
                </div>

                <div class="mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <select class="form-select" id="ciudad" name="ciudad" required>
                        <option value="">Elegí una opción</option>
                        <?php foreach (['buenos-aires' => 'Buenos Aires', 'cordoba' => 'Córdoba', 'rosario' => 'Rosario'] as $val => $txt): ?>
                            <option value="<?php echo $val; ?>" <?php echo ($v['ciudad'] === $val) ? 'selected' : ''; ?>>
                                <?php echo $txt; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="comentarios" class="form-label">Comentarios</label>
                    <textarea class="form-control" id="comentarios" name="comentarios"
                              rows="3"><?php echo htmlspecialchars($v['comentarios']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Enviar</button>
            </form>
        </div>
    </div>
</body>
</html>