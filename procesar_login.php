<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $password = $_POST['contrasena'] ?? '';

    if ($nombre == 'prueba' && $password == '123456') {
        $_SESSION['usuario'] = $usuario;
        header('Location: menu.php'); 
        exit();
    } else {
        
        header('Location: login.php?error=1');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}

?>