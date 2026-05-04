<?php
// Desactivamos la salida de errores hacia la pantalla para evitar que rompan el PDF
error_reporting(0);
ini_set('display_errors', 0);

require_once "../includes/conexion.php"; 
require_once dirname(__DIR__) . '/lib/phpqrcode/qrlib.php';
require_once dirname(__DIR__) . '/lib/fpdf/fpdf.php';

$conexion = new Conexion();
$conn = $conexion->conectar();

// 1. Validamos el ID que viene por la URL
if (!isset($_GET['id'])) {
    die("ID no válido");
}

$id_real = $_GET['id']; // Usaremos $id_real en todo el documento

// 2. Buscar datos en la BD
$stmt = $conn->prepare("SELECT * FROM certificados WHERE id_cert = ?");
$stmt->bind_param("s", $id_real);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Certificado no encontrado");
}

$cert = $result->fetch_assoc();

// 3. Lógica de Seguridad: Ofuscación para la vista impresa
// Ejemplo: De CERT-2026-003 a CXX-XXXX-XX03
$id_visual = substr($id_real, 0, 1) . "XX-XXXX-XX" . substr($id_real, -2);

// 4. Definir el link (con urlencode para proteger los espacios/hora)
$link = BASE_URL . "public/verificar.php?id=" . urlencode($id_real);
$qrDir = "../qr/";

if (!file_exists($qrDir)) {
    mkdir($qrDir, 0777, true);
}

$qrFile = $qrDir . md5($id_real) . ".png";

// 5. Generar el QR
QRcode::png($link, $qrFile, QR_ECLEVEL_L, 5);

// 6. Crear el PDF (Reverso)
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Título
$pdf->SetY(80);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('VERIFICACIÓN ELECTRÓNICA'), 0, 1, 'C');

// Insertar imagen QR
$pdf->Image($qrFile, 123, 95, 50, 50); 

// Instrucciones
$pdf->SetY(150);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(100, 100, 100);
$pdf->MultiCell(0, 7, utf8_decode("Este documento cuenta con una firma digital verificable.\nPara validar su autenticidad, escanee el código QR."), 0, 'C');

// ID Ofuscado - CORREGIDO: Usamos $id_visual
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 10, utf8_decode('ID de Verificación: ') . $id_visual, 0, 0, 'C');

// Salida del PDF - CORREGIDO: Usamos $id_real para el nombre del archivo descargado
$pdf->Output("I", "Reverso_Certificado_" . md5($id_real) . ".pdf");