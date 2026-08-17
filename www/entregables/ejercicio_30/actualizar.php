<?php
require_once '../../conexion.php';

$id      = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$producto = trim($_POST['producto'] ?? '');
$precio   = trim($_POST['precio'] ?? '');

if ($id <= 0 || $producto === '' || !is_numeric($precio) || (float)$precio < 0) {
    die('Datos inválidos.');
}

$conn = conectar();
$stmt = mysqli_prepare($conn, "UPDATE catalogo SET producto = ?, precio = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'sdi', $producto, (float)$precio, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

header('Location: editar.php');
exit;