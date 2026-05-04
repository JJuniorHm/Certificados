<?php
session_start();

// Usamos la misma variable que definimos en tu lgin.php
if (isset($_SESSION['usuario_id'])) {
    // Si hay sesión, mandamos al panel de control
    header("Location: assets/index.html");
} else {
    // Si no, al login
    header("Location: public/login.php");
}
exit();