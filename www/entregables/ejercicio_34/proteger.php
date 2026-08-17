<?php
// Seguridad: sin sesión activa, nadie entra a las páginas del ABM.
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: login.php');
    exit;
}