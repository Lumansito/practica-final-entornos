<?php
$visita = isset($_COOKIE['contador']) ? (int)$_COOKIE['contador'] + 1 : 1;
setcookie('contador', $visita, time() + 30 * 24 * 60 * 60, '/');

if ($visita === 1) {
    $mensaje = 'Primera visita';
    $clase   = 'primary';
} else {
    $mensaje = "Visita N° $visita";
    $clase   = 'success';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador de visitas</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4 text-center" style="max-width: 420px; margin: auto;">
            <h1 class="h4 mb-3">Contador de visitas</h1>
            <div class="alert alert-<?php echo $clase; ?> mb-3"><?php echo $mensaje; ?></div>
            <a href="contador.php" class="btn btn-primary w-100">Recargar</a>
        </div>
    </div>
</body>
</html>