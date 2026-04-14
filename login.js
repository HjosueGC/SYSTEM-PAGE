document.getElementById('loginform').addEventListener('submit', function(e) {
    e.preventDefault();

    const datos = new FormData(this);

    // Usamos URLSearchParams para que el servidor no tenga excusas con el formato
    const params = new URLSearchParams();
    for (const pair of datos) {
        params.append(pair[0], pair[1]);
    }

    // USA LA RUTA COMPLETA PARA EVITAR EL ERROR 405
    fetch('http://localhost/control_api/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: params
    })
    .then(respuesta => {
        if (!respuesta.ok) {
            throw new Error('Error en el servidor: ' + respuesta.status);
        }
        return respuesta.json();
    })
    .then(resultado => {
        if(resultado.status === "success") {
            window.location.href = (resultado.tipo === "admin") ? 'admin_index.php' : 'pago_alumno.php';
        } else {
            alert(resultado.message || 'Datos incorrectos');
        }
    })
    .catch(error => {
        console.error('Error detallado:', error);
        alert('Hubo un fallo: ' + error.message);
    });
});