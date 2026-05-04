<?php
require_once "../includes/conexion.php"; 
require_once dirname(__DIR__) . '/lib/phpqrcode/qrlib.php';
require_once dirname(__DIR__) . '/lib/fpdf/fpdf.php';

$conexion = new Conexion();
$conn = $conexion->conectar();

if (!isset($_GET['id'])) {
    die("ID no válido");
}

$id_real = $_GET['id']; // El ID completo para la base de datos y el QR

// 1. Buscar datos

$stmt = $conn->prepare("SELECT * FROM certificados WHERE id_cert = ?");
$stmt->bind_param("s", $id_real);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Certificado no encontrado");
}

$cert = $result->fetch_assoc();

// 2. Lógica de Seguridad: Ofuscación del ID para la vista impresa

// Ejemplo: De UNH-2026-AB8FA6 a UXX-XXXX-XXA6

$id_visual = substr($id_real, 0, 1) . "XX-XXXX-XX" . substr($id_real, -2);

// 3. Definir el link (REAL) y la ruta del archivo QR

$link = BASE_URL . "public/verificar.php?id=" . $id_real;
$qrDir = "../qr/";

if (!file_exists($qrDir)) {
    mkdir($qrDir, 0777, true);
}

$qrFile = $qrDir . $id_real . ".png";

// 4. Generar el QR físicamente

QRcode::png($link, $qrFile, QR_ECLEVEL_L, 5);

// 5. Crear el PDF (Reverso Minimalista)

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Título técnico

$pdf->SetY(80);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('VERIFICACIÓN ELECTRÓNICA'), 0, 1, 'C');

// INSERTAR QR (Usa el archivo físico generado)

$pdf->Image($qrFile, 123, 95, 50, 50); 


// Instrucciones
$pdf->SetY(150);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(100, 100, 100);
$pdf->MultiCell(0, 7, utf8_decode("Este documento cuenta con una firma digital verificable.\nPara validar su autenticidad, escanee el código QR."), 0, 'C');

// ID de respaldo OFUSCADO (Protección contra falsificaciones visuales)

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 10);
// Usamos utf8_decode para evitar el error de "VerificaciÃ³n"

$pdf->Cell(0, 10, utf8_decode('ID de Verificación: ') . $id_visual, 0, 0, 'C');

$pdf->Output("I", "Reverso_Certificado_" . $id_real . ".pdf");
