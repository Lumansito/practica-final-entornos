<?php
/**
 * conexion.php
 * Conexión central a MySQL usando mysqli (reemplaza a mysql_* que fue eliminado en PHP 7+).
 * Host "db" = nombre del servicio definido en docker-compose.yml
 */

function conectar() {
    $host     = 'db';
    $usuario  = 'root';
    $clave    = 'marco';
    $basedatos = 'Compras';

    $conn = @mysqli_connect($host, $usuario, $clave, $basedatos);

    if (!$conn) {
        die('Error de conexión a la base de datos: ' . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

/**
 * Conecta a una base específica distinta a Compras (ej. base2, prueba).
 */
function conectarBase($nombreBase) {
    $host = 'db';
    $conn = @mysqli_connect($host, 'root', 'marco', $nombreBase);

    if (!$conn) {
        die('Error de conexión a la base "' . $nombreBase . '": ' . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
