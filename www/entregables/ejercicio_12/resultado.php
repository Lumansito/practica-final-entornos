<?php
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'POST') {
    $valor  = isset($_POST['valor']) ? $_POST['valor'] : '';
    $titulo = 'Datos recibidos por POST';
} else {
    $valor  = isset($_GET['valor']) ? $_GET['valor'] : '';
    $titulo = 'Datos recibidos por GET';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la búsqueda</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <h1 class="h4 mb-3"><?php echo $titulo; ?></h1>
            <p class="mb-1"><strong>Método usado:</strong> <code><?php echo $metodo; ?></code></p>
            <p class="mb-0"><strong>Valor recibido:</strong> <?php echo htmlspecialchars($valor); ?></p>
            <a href="buscar.html" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</body>
</html>