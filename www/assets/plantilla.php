<?php
/**
 * plantilla.php
 * Plantilla base que muestra cómo se conectan HTML + CSS + Bootstrap (CDN).
 * Uso: cada página hace include('assets/plantilla.php');
 *
 * Variables opcionales:
 *   $titulo     -> título de la pestaña (default: "Práctica PHP")
 *   $estiloExtra-> ruta de una hoja de estilos propia adicional
 */

$titulo = isset($titulo) ? $titulo : 'Práctica PHP - Entornos Gráficos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?></title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Hoja de estilos propia (opcional) -->
    <?php if (isset($estiloExtra)): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars($estiloExtra); ?>">
    <?php endif; ?>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Práctica PHP</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/index.php">Inicio</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    <!-- Contenido de cada página -->
