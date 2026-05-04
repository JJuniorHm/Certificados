<?php
// public/verificar.php
require_once "../includes/conexion.php";

$conexion = new Conexion();
$conn = $conexion->conectar();

// 1. Recibimos el ID y lo limpiamos profundamente
// urldecode convierte los %20 en espacios y trim quita espacios invisibles a los lados
$id_url = isset($_GET['id']) ? $_GET['id'] : '';
$id = trim(urldecode($id_url)); 

$cert = null;

if (!empty($id)) {
    // 2. Buscamos el certificado por su ID exacto (incluyendo la hora si está en la BD)
    $stmt = $conn->prepare("SELECT * FROM certificados WHERE id_cert = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cert = $result->fetch_assoc();

    // 3. Si existe, registramos la verificación
    if ($cert) {
        $ip = $_SERVER['REMOTE_ADDR'];
        // Asegúrate de que tu tabla 'verificaciones' acepte el ID con espacios
        $stmtLog = $conn->prepare("INSERT INTO verificaciones (certificado_id, ip) VALUES (?, ?)");
        $stmtLog->bind_param("ss", $id, $ip);
        $stmtLog->execute();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Certificado - UNHEVAL</title>
    <!-- Usamos la ruta hacia atrás para jalar el CSS de assets -->
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
</head>
<body class="bg-gradient-light">

    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white text-center">
                        <img src="../assets/img/logo_unheval.png" alt="Logo UNHEVAL" style="height: 60px;" class="mb-2">
                        <h6 class="m-0 font-weight-bold text-primary">Sistema de Validación de Certificados</h6>
                    </div>
                    <div class="card-body text-center">
                        <?php if ($cert): ?>
                            <!-- CASO: CERTIFICADO VÁLIDO -->
                            <div class="mb-4">
                                <i class="fas fa-check-circle text-success fa-4x mb-3"></i>
                                <h2 class="text-success font-weight-bold">¡Documento Válido!</h2>
                                <p class="text-muted small">Este certificado ha sido emitido oficialmente por la Facultad de Ciencias Agrarias.</p>
                            </div>

                            <div class="table-responsive text-left">
                                <table class="table table-bordered text-dark" width="100%" cellspacing="0">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light" width="40%">Código de Registro</th>
                                            <td><?php echo $cert['id_cert']; ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Estudiante</th>
                                            <td><?php echo strtoupper($cert['nombre']); ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Evento / Curso</th>
                                            <td><?php echo $cert['evento']; ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Fecha de Emisión</th>
                                            <td><?php echo date("d/m/Y", strtotime($cert['fecha'])); ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Estado</th>
                                            <td><span class="badge badge-success">ACTIVO</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <!-- CASO: ERROR / NO ENCONTRADO -->
                            <div class="py-5">
                                <i class="fas fa-exclamation-triangle text-danger fa-4x mb-3"></i>
                                <h2 class="text-danger font-weight-bold">Error de Validación</h2>
                                <p class="text-dark">El código escaneado no coincide con ningún certificado en nuestros registros oficiales.</p>
                                <hr>
                                <p class="text-muted small">Por favor, verifique que el QR esté limpio y vuelva a escanearlo. Si el problema persiste, contacte con la facultad.</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <p class="text-xs text-gray-500">© 2026 Universidad Nacional Hermilio Valdizán - Facultad de Ciencias Agrarias</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>