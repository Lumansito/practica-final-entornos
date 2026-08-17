<?php
/**
 * enviar.php — Mail con archivo adjunto (MIME multipart en PHP nativo).
 *
 * CÓMO FUNCIONAN LOS BOUNDARIES MIME (sin librerías externas):
 *
 * 1. Un correo normal es una sola parte: cabeceras + cuerpo.
 * 2. Para adjuntar, el mensaje se vuelve "multipart/mixed": varias partes
 *    separadas por una línea especial llamada "boundary" (una cadena única).
 * 3. El navegador/mail server sabe dónde termina una parte y empieza otra
 *    porque busca la línea "--BOUNDARY".
 * 4. Cada parte tiene sus propias cabeceras (Content-Type, Content-Disposition...)
 *    que dicen si es texto HTML, el adjunto con su nombre, etc.
 *
 * Estructura final del mensaje:
 *   Cabeceras del mail (To, Subject, MIME-Version, Content-Type: multipart/mixed; boundary="...")
 *   --BOUNDARY
 *   Content-Type: text/html; charset=UTF-8
 *   <cuerpo del mail>
 *   --BOUNDARY
 *   Content-Type: application/octet-stream; name="archivo.pdf"
 *   Content-Transfer-Encoding: base64
 *   Content-Disposition: attachment; filename="archivo.pdf"
 *   <contenido del archivo codificado en base64>
 *   --BOUNDARY--
 */

// Boundary: cadena aleatoria única que separa las partes.
$boundary = 'bound_' . md5(uniqid((string)mt_rand(), true));

$nombre  = trim($_POST['nombre'] ?? '');
$email   = trim($_POST['email'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

// Se asume que el formulario tiene <input type="file" name="archivo">
$archivo  = isset($_FILES['archivo']) ? $_FILES['archivo'] : null;

$para     = 'admin@localhost';
$asunto   = 'Nuevo mensaje de contacto (con adjunto)';
$from     = $email;

// Cabeceras del mensaje en general: marcan el tipo multipart y el boundary.
$cabeceras  = "MIME-Version: 1.0\r\n";
$cabeceras .= "From: $from\r\n";
$cabeceras .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

// --- Parte 1: el cuerpo en HTML ---
$cuerpo  = "--$boundary\r\n";
$cuerpo .= "Content-Type: text/html; charset=UTF-8\r\n";
$cuerpo .= "\r\n";
$cuerpo .= "<html><body>
    <h2>Mensaje de contacto</h2>
    <p><strong>Nombre:</strong> " . htmlspecialchars($nombre) . "</p>
    <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
    <p>" . nl2br(htmlspecialchars($mensaje)) . "</p>
    </body></html>\r\n";

// --- Parte 2 (opcional): el archivo adjunto ---
if ($archivo && $archivo['error'] === UPLOAD_ERR_OK && is_uploaded_file($archivo['tmp_name'])) {
    // 1) Leemos el archivo y lo codificamos en base64: el correo es texto y un
    //    archivo binario no se puede mandar "crudo", así que se traduce a texto.
    $contenido = base64_encode(file_get_contents($archivo['tmp_name']));

    // 2) Partimos el base64 en líneas de 72 chars (RFC 2045, requiere máx. 76)
    //    para que los servidores de correo lo acepten.
    $contenido = chunk_split($contenido, 72, "\r\n");

    // 3) Agregamos la parte del adjunto con el mismo boundary.
    $cuerpo .= "--$boundary\r\n";
    $cuerpo .= "Content-Type: application/octet-stream; name=\"" . $archivo['name'] . "\"\r\n";
    $cuerpo .= "Content-Transfer-Encoding: base64\r\n";
    $cuerpo .= "Content-Disposition: attachment; filename=\"" . $archivo['name'] . "\"\r\n";
    $cuerpo .= "\r\n";
    $cuerpo .= $contenido . "\r\n";
}

// --- Cierre: el boundary final lleva "--" al final ---
$cuerpo .= "--$boundary--\r\n";

// En local sin SMTP devolverá false; la estructura del mensaje es lo importante.
$ok = mail($para, $asunto, $cuerpo, $cabeceras);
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
                <div class="alert alert-success">Mensaje enviado (con adjunto).</div>
            <?php else: ?>
                <div class="alert alert-warning">
                    No se pudo enviar (falta SMTP en local). Revisá la estructura del mensaje con el código comentado.
                </div>
            <?php endif; ?>
            <a href="../ejercicio_32/contacto.html" class="btn btn-secondary w-100">Volver</a>
        </div>
    </div>
</body>
</html>