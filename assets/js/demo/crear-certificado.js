// assets/js/demo/crear-certificado.js
$(document).ready(function() {
    $("#formCrearCertificado").on("submit", function(e) {
        e.preventDefault();
        
        const datos = $(this).serialize();

        $.ajax({
            // Sube un nivel para encontrar la carpeta ajax en la raíz
            url: "../ajax/guardar_certificado.php",
            type: "POST",
            data: datos,
            success: function(response) {
                // Ahora pasamos Título y Mensaje
                Notificar.exito("¡Registrado!", "QR de certificado generado con éxito")
                .then((result) => {
                    // Solo se ejecuta al hacer clic en el botón
                    if (result.isConfirmed) {
                        window.location.href = "tables.html"; 
                    }
                });
            },
            error: function() {
                Notificar.error("Error Crítico", "No se pudo conectar con el servidor.");
            }
        });
    });
});