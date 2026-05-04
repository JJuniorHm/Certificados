const Notificar = {
    exito: function(titulo, mensaje) {
        return Swal.fire({
            title: titulo,
            text: mensaje,
            icon: 'success',
            confirmButtonColor: '#4e73df'
        });
    },
    error: function(titulo, mensaje) {
        return Swal.fire({
            title: titulo,
            text: mensaje,
            icon: 'error',
            confirmButtonColor: '#e74a3b'
        });
    }
};