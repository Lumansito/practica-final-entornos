<?php
session_start();

if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4 text-center" style="max-width: 420px; margin: auto;">
            <div class="alert alert-success mb-3">Bienvenido</div>
            <p class="text-muted">Estás viendo esta página porque la sesión está activa.</p>
            <a href="logout.php" class="btn btn-danger w-100">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>