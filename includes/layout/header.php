<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Certificados - UNHEVAL</title>
    <!-- Rutas absolutas para que funcionen en cualquier subcarpeta -->
    <link href="/Certificados_con_qr/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="/Certificados_con_qr/assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="/Certificados_con_qr/assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- BARRA LATERAL (SIDEBAR) -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/Certificados_con_qr/public/dashboard.php">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-certificate"></i></div>
                <div class="sidebar-brand-text mx-3">UNHEVAL</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item"><a class="nav-link" href="/Certificados_con_qr/public/dashboard.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Gestión</div>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCert">
                    <i class="fas fa-fw fa-file-contract"></i><span>Certificados</span>
                </a>
                <div id="collapseCert" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="/Certificados_con_qr/modules/certificados/listar.php">Listado General</a>
                        <a class="collapse-item" href="/Certificados_con_qr/modules/certificados/crear.php">Emitir Nuevo</a>
                    </div>
                </div>
            </li>
        </ul>

        <!-- CONTENIDO DE LA PÁGINA -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- BARRA SUPERIOR (TOPBAR) -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- ... Aquí va todo el contenido del <nav> original (buscador, usuario, etc.) ... -->
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Administrador</span>
                                <img class="img-profile rounded-circle" src="/Certificados_con_qr/assets/img/undraw_profile.svg">
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- INICIO DEL CONTENEDOR FLUIDO (Aquí empieza el contenido de cada página) -->
                <div class="container-fluid">