<?php
session_start();
require_once "../includes/conexion.php";

$conexion = new Conexion();
$conn = $conexion->conectar();

// Validar que lleguen datos
if (!isset($_POST['usuario']) || !isset($_POST['password'])) {
    echo "Datos incompletos";
    exit;
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Consulta preparada
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verificar contraseña
    if (password_verify($password, $user['password'])) {

        // Verificar estado
        if ($user['estado'] == 0) {
            echo "Usuario inactivo";
            exit;
        }

        // --- CAMBIO AQUÍ PARA COINCIDIR CON TU INDEX.PHP ---
        $_SESSION['usuario_id'] = $user['id_users'];
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['rol'] = $user['rol'];

        // Registrar log
        $stmtLog = $conn->prepare("INSERT INTO logs (accion, descripcion, usuario_id) VALUES (?, ?, ?)");
        $accion = "LOGIN";
        $descripcion = "Inicio de sesión";
        $stmtLog->bind_param("ssi", $accion, $descripcion, $user['id_users']);
        $stmtLog->execute();

        echo "ok";

    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Usuario no encontrado";
}