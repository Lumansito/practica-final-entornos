<?php
/**
 * enviar.php
 * Función de envío de correo con mail() nativo de PHP.
 *
 * NOTA: en entornos locales (Windows/Docker) sin un servidor SMTP configurado,
 * mail() suele fallar en silencio o devolver false. Está dejada a propósito como
 * función simple; si se quiere envío real, configurar un agente SMTP (msmtp/ssmtp).
 */

function enviarCorreo($para, $asunto, $mensaje, $cabeceras = []) {
    $cabecerasDefault = [
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/html; charset=UTF-8',
        'From'         => 'no-reply@localhost',
        'X-Mailer'     => 'PHP/' . phpversion(),
    ];

    $todas = array_merge($cabecerasDefault, $cabeceras);

    $cabecerasRaw = '';
    foreach ($todas as $clave => $valor) {
        $cabecerasRaw .= "$clave: $valor\r\n";
    }

    return mail($para, $asunto, $mensaje, $cabecerasRaw);
}
