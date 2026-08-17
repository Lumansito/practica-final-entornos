<?php
$tema = isset($_COOKIE['tema']) ? $_COOKIE['tema'] : 'claro';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tema'])) {
    $tema = $_POST['tema'];
    setcookie('tema', $tema, time() + 30 * 24 * 60 * 60, '/');
    header('Location: tema.php');
    exit;
}

$css = $tema . '.css';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selector de tema</title>
    <link rel="stylesheet" href="<?php echo $css; ?>">
</head>
<body>
    <div class="contenedor">
        <h1>Selector de tema</h1>
        <p>Elegí un tema y recargá la página para ver el cambio.</p>
        <p class="activo">Tema actual: <strong><?php echo $tema; ?></strong></p>

        <form method="post" action="tema.php">
            <select name="tema" id="tema">
                <option value="claro"  <?php echo $tema === 'claro'  ? 'selected' : ''; ?>>Claro</option>
                <option value="oscuro" <?php echo $tema === 'oscuro' ? 'selected' : ''; ?>>Oscuro</option>
                <option value="color"  <?php echo $tema === 'color'  ? 'selected' : ''; ?>>Color</option>
            </select>
            <button type="submit">Aplicar</button>
        </form>
    </div>
</body>
</html>