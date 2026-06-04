document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector(".materias");
    if (!container) return;

    fetch('../propiedades/obtener_materias_alumno.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success' && data.data.length > 0) {
                let html = '';
                data.data.forEach(m => {
                    let porcentajeColor = '';
                    let porcentajeTexto = '';
                    if (m.porcentaje_asistencia >= 80) {
                        porcentajeColor = 'var(--exito)';
                        porcentajeTexto = 'Excelente';
                    } else if (m.porcentaje_asistencia >= 60) {
                        porcentajeColor = 'var(--advertencia)';
                        porcentajeTexto = 'Regular';
                    } else {
                        porcentajeColor = 'var(--error)';
                        porcentajeTexto = 'Bajo';
                    }

                    html += `
                        <article class="materias__materia">
                            <div class="materia-header">
                                <h2>${escapeHtml(m.nombre_materia)}</h2>
                            </div>
                            <div class="materia-info">
                                <p><strong>Maestro:</strong> ${escapeHtml(m.maestro_nombre)} ${escapeHtml(m.maestro_apellido)}</p>
                            </div>
                            <div class="materia-asistencia">
                                <div class="progreso-container">
                                    <div class="progreso-barra" style="width: ${m.porcentaje_asistencia}%;"></div>
                                    <span class="porcentaje-numero">${m.porcentaje_asistencia}%</span>
                                </div>
                                <p class="estado-asistencia" style="color: ${porcentajeColor}">${porcentajeTexto}</p>
                                <small>${m.asistencias_totales} / ${m.dias_clase} días</small>
                            </div>
                            <div class="materia-acciones">
                                <a href="alumno-asistencias.php?materia_id=${m.id}" class="btn-ver-asistencias">Ver asistencias</a>
                            </div>
                        </article>
                    `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<p class="no-materias">No tienes materias asignadas.</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<p class="error">Error al cargar materias.</p>';
        });

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
    }
});