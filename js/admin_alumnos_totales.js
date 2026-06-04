document.addEventListener('DOMContentLoaded', function() {
    fetch('../propiedades/total_alumnos.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('total-alumnos').textContent = data.total_alumnos;
            }
        })
        .catch(error => console.error('Error al obtener total de alumnos:', error));
});