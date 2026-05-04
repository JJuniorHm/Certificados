<?php
require_once "../includes/conexion.php";

header('Content-Type: application/json');

$conexion = new Conexion();
$conn = $conexion->conectar();

// Validar sesión (opcional pero recomendado)
session_start();
if (!isset($_SESSION['id'])) {
    echo json_encode(["error" => "No autorizado"]);
    exit;
}

// Total de certificados
$sqlTotal = "SELECT COUNT(*) AS total FROM certificados";
$total = $conn->query($sqlTotal)->fetch_assoc()['total'];

// Certificados por mes (año actual)
$sqlMes = "
SELECT 
    MONTH(created_at) AS mes,
    COUNT(*) AS total
FROM certificados
WHERE YEAR(created_at) = YEAR(CURDATE())
GROUP BY mes
ORDER BY mes
";

$resMes = $conn->query($sqlMes);
$dataMes = [];

while ($row = $resMes->fetch_assoc()) {
    $dataMes[] = [
        "mes" => (int)$row['mes'],
        "total" => (int)$row['total']
    ];
}

// Certificados por año
$sqlAnio = "
SELECT 
    YEAR(created_at) AS anio,
    COUNT(*) AS total
FROM certificados
GROUP BY anio
ORDER BY anio
";

$resAnio = $conn->query($sqlAnio);
$dataAnio = [];

while ($row = $resAnio->fetch_assoc()) {
    $dataAnio[] = [
        "anio" => (int)$row['anio'],
        "total" => (int)$row['total']
    ];
}

// Certificados por tipo
$sqlTipo = "
SELECT tipo, COUNT(*) AS total
FROM certificados
GROUP BY tipo
";

$resTipo = $conn->query($sqlTipo);
$dataTipo = [];

while ($row = $resTipo->fetch_assoc()) {
    $dataTipo[] = [
        "tipo" => $row['tipo'],
        "total" => (int)$row['total']
    ];
}

// Total de verificaciones
$sqlVerif = "SELECT COUNT(*) AS total FROM verificaciones";
$totalVerif = $conn->query($sqlVerif)->fetch_assoc()['total'];

// Respuesta final
echo json_encode([
    "total_certificados" => (int)$total,
    "total_verificaciones" => (int)$totalVerif,
    "por_mes" => $dataMes,
    "por_anio" => $dataAnio,
    "por_tipo" => $dataTipo
]);
