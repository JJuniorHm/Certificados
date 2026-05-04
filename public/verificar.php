<?php
require_once "../includes/conexion.php";

$conexion = new Conexion();
$conn = $conexion->conectar();

if (!isset($_GET['id'])) {
    echo "Código inválido";
    exit;
}

$id = $_GET['id'];

// Buscar certificado
$stmt = $conn->prepare("SELECT * FROM certificados WHERE id_cert = ?");
$stmt->bind_param("s", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $cert = $result->fetch_assoc();

    // Registrar verificación
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmtLog = $conn->prepare("INSERT INTO verificaciones (certificado_id, ip) VALUES (?, ?)");
    $stmtLog->bind_param("ss", $id, $ip);
    $stmtLog->execute();

    echo "<h2>Certificado válido</h2>";
    echo "Nombre: " . $cert['nombre'] . "<br>";
    echo "Evento: " . $cert['evento'] . "<br>";
    echo "Fecha: " . $cert['fecha'];

} else {
    echo "<h2>Certificado no válido</h2>";
}
