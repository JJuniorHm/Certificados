<?php
session_start();
require_once "../includes/conexion.php";

if (!isset($_SESSION['id'])) {
    echo "No autorizado";
    exit;
}

$conexion = new Conexion();
$conn = $conexion->conectar();

// Validar datos
if (!isset($_POST['nombre']) || !isset($_POST['evento']) || !isset($_POST['fecha'])) {
    echo "Datos incompletos";
    exit;
}

$nombre = $_POST['nombre'];
$dni    = $_POST['dni'] ?? null;
$evento = $_POST['evento'];
$tipo   = $_POST['tipo'] ?? "certificado";
$fecha  = $_POST['fecha'];

$usuario_id = $_SESSION['id'];

// Generar ID único
$id_cert = "UNH-" . date("Y") . "-" . strtoupper(substr(md5(uniqid()), 0, 6));

// Generar link de verificación
$link = "http://localhost/certificados_qr/public/verificar.php?id=" . $id_cert;

// Guardar en BD
$stmt = $conn->prepare("
INSERT INTO certificados (id_cert, nombre, dni, evento, tipo, fecha, codigo_qr, usuario_id)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("sssssssi", $id_cert, $nombre, $dni, $evento, $tipo, $fecha, $link, $usuario_id);

if ($stmt->execute()) {

    // Log
    $accion = "CREATE_CERT";
    $descripcion = "Creó certificado " . $id_cert;

    $stmtLog = $conn->prepare("INSERT INTO logs (accion, descripcion, usuario_id) VALUES (?, ?, ?)");
    $stmtLog->bind_param("ssi", $accion, $descripcion, $usuario_id);
    $stmtLog->execute();

    echo json_encode([
        "status" => "ok",
        "id" => $id_cert,
        "qr" => "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($link)
    ]);

} else {
    echo "Error al guardar";
}
