$(document).ready(function() {
    $('#dataTable').DataTable({
        "ajax": {
            "url": "../ajax/listar_certificados.php", // Ruta desde la raíz donde está el HTML
            "dataSrc": "" // Para leer el array directo
        },
        "columns": [
            { "data": "id_cert" },    // Columna: id
            { "data": "nombre" },     // Columna: Docente o estudiante
            { "data": "dni" },        // Columna: DNI
            { "data": "evento" },     // Columna: evento o curso
            { "data": "fecha" },      // Columna: fecha
            // Dentro de la configuración de columnas de tu DataTable
            { 
                "data": "id_cert",
                "render": function(data) {
                    // Quitamos "assets/" de la ruta porque el HTML está en la raíz
                    return `
                        <a href="../ajax/generar_pdf.php?id=${data}" target="_blank" class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>`;
                }
            }
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });
});