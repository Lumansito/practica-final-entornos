<?php
require_once '../../conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $conn = conectar();
    $stmt = mysqli_prepare($conn, "DELETE FROM catalogo WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $borrado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

header('Location: editar.php');
exit;