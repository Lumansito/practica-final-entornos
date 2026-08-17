<?php
$resultado = '';
$edad = '';

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'POST') {
    $valor  = isset($_POST['edad']);
    $edad = trim($_POST['edad'] ?? '');
    if ($edad === '' || !is_numeric($edad)) {
        $resultado = 'Ingresá una edad válida.';
    } elseif ((int)$edad >= 18) {
        $resultado = 'Mayor de edad';
    } else {
        $resultado = 'Menor de edad';
    }
} 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edad</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 420px;">
            <h1 class="h4 mb-3">¿Mayor o menor de edad?</h1>

            <?php if ($resultado): ?>
                <div class="alert alert-<?php echo ($resultado === 'Mayor de edad') ? 'success' : 'danger'; ?>">
                    <?php echo htmlspecialchars($resultado); ?>
                </div>
            <?php endif; ?>

            <?php if ($metodo != 'POST'): ?>
                <form method="post" action="edad.php">
                    <label for="edad" class="form-label">Ingresá tu edad</label>
                    <input type="number" class="form-control mb-3" id="edad" name="edad" min="0" max="130">
                    <button type="submit" name="submit" value="1" class="btn btn-primary w-100">Enviar</button>
                </form>
            <?php else: ?>
                <a href="edad.php" class="btn btn-secondary w-100">Probar otra edad</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>