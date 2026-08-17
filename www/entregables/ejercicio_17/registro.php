<?php
$errores = [];
$v = ['nombre' => '', 'email' => '', 'edad' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['nombre'] = trim($_POST['nombre'] ?? '');
    $v['email']  = trim($_POST['email'] ?? '');
    $v['edad']   = trim($_POST['edad'] ?? '');

    if ($v['nombre'] === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    }

    if ($v['email'] === '') {
        $errores['email'] = 'El email es obligatorio.';
    } else {
        $posArroba = strpos($v['email'], '@');
        $posPunto  = strrpos($v['email'], '.');
        if ($posArroba === false || $posPunto === false || $posPunto < $posArroba) {
            $errores['email'] = 'El email debe contener "@" y un punto después de la arroba.';
        }
    }

    if ($v['edad'] === '' || !ctype_digit($v['edad']) || (int)$v['edad'] < 0 || (int)$v['edad'] > 120) {
        $errores['edad'] = 'La edad debe ser un entero entre 0 y 120.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 480px;">
            <h1 class="h4 mb-3">Registro</h1>
            <form method="post" action="registro.php">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control <?php echo isset($errores['nombre']) ? 'is-invalid' : ''; ?>"
                           id="nombre" name="nombre" value="<?php echo htmlspecialchars($v['nombre']); ?>">
                    <?php if (isset($errores['nombre'])): ?>
                        <div class="invalid-feedback"><?php echo $errores['nombre']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control <?php echo isset($errores['email']) ? 'is-invalid' : ''; ?>"
                           id="email" name="email" value="<?php echo htmlspecialchars($v['email']); ?>">
                    <?php if (isset($errores['email'])): ?>
                        <div class="invalid-feedback"><?php echo $errores['email']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control <?php echo isset($errores['edad']) ? 'is-invalid' : ''; ?>"
                           id="edad" name="edad" value="<?php echo htmlspecialchars($v['edad']); ?>">
                    <?php if (isset($errores['edad'])): ?>
                        <div class="invalid-feedback"><?php echo $errores['edad']; ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary w-100">Registrar</button>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errores): ?>
                <div class="alert alert-success mt-3 mb-0">Registro válido. ¡Bienvenido!</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>