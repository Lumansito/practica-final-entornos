<?php
$usuario = isset($_COOKIE['usuario']) ? $_COOKIE['usuario'] : '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $recordar = isset($_POST['recordar']);

    if ($recordar) {
        setcookie('usuario', $usuario, time() + 30 * 24 * 60 * 60, '/');
        $mensaje = 'Usuario guardado por 30 días.';
    } else {
        setcookie('usuario', '', time() - 3600, '/');
        $mensaje = 'No se guardó el usuario.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Recordarme</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4" style="max-width: 420px; margin: auto;">
            <h1 class="h4 mb-3">Iniciar sesión</h1>

            <?php if ($mensaje): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <!-- El campo viene pre-rellenado con la cookie -->
                    <input type="text" class="form-control" id="usuario" name="usuario"
                           value="<?php echo htmlspecialchars($usuario); ?>">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="recordar" name="recordar"
                           value="1" <?php echo ($usuario !== '') ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="recordar">Recordarme</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>