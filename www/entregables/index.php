<?php
$dir = __DIR__ . '/';
$base = 'http://' . $_SERVER['HTTP_HOST'] . '/entregables/';
$ejercicios = [];
for ($i = 1; $i <= 34; $i++) {
    $carpeta = 'ejercicio_' . $i;
    if (is_dir($dir . $carpeta)) {
        $archivos = array_diff(scandir($dir . $carpeta), ['.', '..']);
        $ejercicios[$carpeta] = $archivos;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entregables - Práctica Final</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h1 class="h3 mb-4">Entregables</h1>
        <p class="text-muted">Carpeta: <code>www/entregables/</code>. Cada ejercicio en su carpeta.</p>
        <table class="table table-hover bg-white shadow-sm rounded">
            <thead>
                <tr><th>Ejercicio</th><th>Archivos</th></tr>
            </thead>
            <tbody>
            <?php foreach ($ejercicios as $carpeta => $archivos): ?>
                <tr>
                    <td><code><?php echo $carpeta; ?></code></td>
                    <td>
                        <?php foreach ($archivos as $f): ?>
                            <a class="btn btn-sm btn-success mb-1" href="<?php echo $base . $carpeta . '/' . $f; ?>" target="_blank"><?php echo htmlspecialchars($f); ?></a>
                        <?php endforeach; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
