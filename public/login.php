<?php
session_start();
// Si el usuario ya tiene una sesión activa, lo redirigimos al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Acceso - Sistema de Certificados</title>

    <!-- Cargamos los estilos desde la carpeta assets[cite: 1, 2] -->
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <!-- Imagen lateral decorativa[cite: 1] -->
                            <div class="col-lg-6 d-none d-lg-block bg-login-image" style="background-image: url('../assets/img/undraw_posting_photo.svg'); background-size: contain; background-repeat: no-repeat; background-position: center;"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">¡Bienvenido!</h1>
                                    </div>
                                    
                                    <!-- Formulario con las clases de SB Admin 2[cite: 1] -->
                                    <form id="formLogin" class="user">
                                        <div class="form-group">
                                            <input type="text" name="usuario" class="form-control form-control-user" 
                                                placeholder="Introduce tu usuario..." required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user" 
                                                placeholder="Contraseña" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Ingresar
                                        </button>
                                    </form>
                                    
                                    <hr>
                                    <!-- Contenedor para mostrar errores sin alerts[cite: 2] -->
                                    <div id="errorMsg" class="text-center small text-danger" style="display:none;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts de la plantilla[cite: 1, 2] -->
    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../assets/js/sb-admin-2.min.js"></script>

    <script>
    $("#formLogin").submit(function(e){
        e.preventDefault();
        $("#errorMsg").hide();

        // Enviamos los datos a tu controlador AJAX
        $.post("../ajax/lgin.php", $(this).serialize(), function(res){
            // Dentro del éxito de tu $.post en login.php
if(res.trim() === "ok"){
    // El ../ sube un nivel (sale de public) y entra a assets
    window.location.href = "../assets/index.html"; 
} else {
                // Mostramos el error directamente en el diseño[cite: 1, 2]
                $("#errorMsg").text(res).fadeIn();
            }
        });
    });
    </script>
</body>
</html>