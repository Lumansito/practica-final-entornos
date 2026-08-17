<?php
require_once 'proteger.php';
require_once 'conexion.php';
require_once '../../mail/enviar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $conn = conectar();

    $stmt = mysqli_prepare($conn, "SELECT producto FROM catalogo WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($fila) {
        $stmt = mysqli_prepare($conn, "DELETE FROM catalogo WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $borrado = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($borrado) {
            $cuerpo = "<p>Se eliminó el producto <strong>" . htmlspecialchars($fila['producto']) . "</strong> (id $id).</p>";
            enviarCorreo('admin@localhost', '[ABM] Baja de producto', $cuerpo);
        }
    }
    mysqli_close($conn);
}

header('Location: listado.php');
exit;