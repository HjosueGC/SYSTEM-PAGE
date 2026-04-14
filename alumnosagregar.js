document.getElementById('formAlumno').addEventListener('submit', function(e) {
    e.preventDefault();

    const datos = new FormData(this);

    fetch('http://localhost/control_api/guardar_alumno.php', {
        method: 'POST',
        body: datos
    })
    .then(respuesta => respuesta.json())
    .then(resultado => {
        alert(resultado.message);
        
        if(resultado.status === "success") {
            this.reset();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('No se pudo conectar con el servidor');
    });
});