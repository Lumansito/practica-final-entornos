<?php
$archivos = [
    'Ej 1  - Currículum semántico'   => 'cv.html',
    'Ej 2  - Estilos en cascada'      => 'cv.html',
    'Ej 3  - Selectores básicos'      => 'selectores.html',
    'Ej 4  - Layout con Flexbox'      => 'navbar.html',
    'Ej 5  - Formato tipográfico'     => 'tipografia.html',
    'Ej 6  - Cargas de Bootstrap'     => 'bootstrap-carga.html',
    'Ej 7  - Sobreescribir Bootstrap' => 'custom.css',
    'Ej 8  - Grid responsive'         => 'grid.html',
    'Ej 9  - Formulario Bootstrap'    => 'login.html',
    'Ej 10 - Alertas y badges'        => 'alertas.html',
    'Ej 11 - Perfil de usuario'       => 'perfil.html',
    'Ej 12 - GET vs POST'             => 'buscar.html',
    'Ej 13 - Tipos de campos'         => 'encuesta.html',
    'Ej 14 - Subida de archivos'      => 'subir.html',
    'Ej 15 - Formulario a sí mismo'   => 'edad.php',
    'Ej 16 - Validar vacíos'          => 'encuesta.php',
    'Ej 17 - Validar email y edad'    => 'registro.php',
    'Ej 18 - Sanitizar para mostrar'  => 'mostrar.php',
    'Ej 19 - Validación cliente+serv' => 'encuesta.php',
    'Ej 20 - Cookie contador'         => 'contador.php',
    'Ej 21 - Recordar usuario'        => 'login.php',
    'Ej 22 - Selector de tema'        => 'tema.php',
    'Ej 23 - Borrar cookie'           => 'borrar.php',
    'Ej 24 - Contador de páginas'     => 'a.php',
    'Ej 25 - Login con sesión'        => 'login.php',
    'Ej 26 - Acumulador en sesión'    => 'sumar.php',
    'Ej 27 - Logout'                  => 'logout.php',
    'Ej 28 - Listado simple'          => 'listado.php',
    'Ej 29 - Alta (INSERT)'           => 'alta.php',
    'Ej 30 - Baja y modificación'     => 'editar.php',
    'Ej 31 - Paginación'              => 'listado.php',
    'Ej 32 - Mail con headers HTML'   => 'enviar.php',
    'Ej 33 - Mail con adjunto'        => 'enviar.php',
    'Ej 34 - Mini ABM con todo'       => 'abm/',
];
$dir = __DIR__ . '/';
$base = 'http://' . $_SERVER['HTTP_HOST'] . '/resueltos/';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicios resueltos - Práctica Final</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h1 class="h3 mb-4">Ejercicios resueltos</h1>
        <p class="text-muted">Carpeta: <code>www/resueltos/</code>. Tocá cada enlace para probar. Los que no existen aparecen en gris.</p>
        <table class="table table-hover bg-white shadow-sm rounded">
            <thead>
                <tr><th>Consigna</th><th>Archivo</th><th>Estado</th></tr>
            </thead>
            <tbody>
            <?php foreach ($archivos as $label => $f):
                $ok = file_exists($dir . $f); ?>
                <tr>
                    <td><?php echo $label; ?></td>
                    <td><code><?php echo htmlspecialchars($f); ?></code></td>
                    <td>
                        <?php if ($ok): ?>
                            <a class="btn btn-sm btn-success" href="<?php echo $base . $f; ?>" target="_blank">Abrir</a>
                        <?php else: ?>
                            <span class="text-secondary">falta</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
