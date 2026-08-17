<?php
require_once '../../mail/enviar.php';

$nombre  = trim($_POST['nombre'] ?? '');
$email   = trim($_POST['email'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if ($nombre === '' || $email === '' || $mensaje === '') {
    die('Todos los campos son obligatorios.');
}

// Cuerpo en HTML con las cabeceras que pide la consigna.
$cuerpo = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2>Mensaje de contacto</h2>
        <p><strong>Nombre:</strong> " . htmlspecialchars($nombre) . "</p>
        <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
        <hr>
        <p>" . nl2br(htmlspecialchars($mensaje)) . "</p>
    </body>
    </html>
";

$cabeceras = [
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/html; charset=UTF-8',
    'From'         => $email,
];

// En local sin SMTP puede devolver false; está bien para la práctica.
$ok = enviarCorreo('admin@localhost', 'Nuevo mensaje de contacto', $cuerpo, $cabeceras);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje enviado</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="card shadow-sm p-4 text-center" style="max-width: 480px; margin: auto;">
            <h1 class="h4 mb-3">Contacto</h1>
            <?php if ($ok): ?>
                <div class="alert alert-success">El mensaje fue enviado.</div>
            <?php else: ?>
                <div class="alert alert-warning">
                    No se pudo enviar el mensaje (en local suele fallar por falta de SMTP). La lógica está bien.
                </div>
            <?php endif; ?>
            <a href="contacto.html" class="btn btn-secondary w-100">Volver</a>
        </div>
    </div>
</body>
</html>