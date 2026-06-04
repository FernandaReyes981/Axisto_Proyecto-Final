let currentPage = 1;
let limit = 10;
let totalPages = 1;
let filtroMateria = '';
let fechaDesde = '';
let fechaHasta = '';

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
}

function cargarAsistencias(page) {
    let url = `../propiedades/obtener_asistencia_alumno.php?page=${page}&limit=${limit}`;
    if (filtroMateria) url += `&materia_id=${filtroMateria}`;
    if (fechaDesde) url += `&fecha_desde=${fechaDesde}`;
    if (fechaHasta) url += `&fecha_hasta=${fechaHasta}`;

    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            const container = document.getElementById('asistencias-container');
            if (data.status === 'success') {
                totalPages = Math.ceil(data.total / limit);
                currentPage = data.page;
                if (data.data.length === 0) {
                    container.innerHTML = '<p class="no-data">No hay asistencias con los filtros seleccionados.</p>';
                    return;
                }
                let html = '<div class="tabla-asistencias">';
                html += '<table>';
                html += '<thead><tr><th>Materia</th><th>Fecha</th><th>Hora</th></tr></thead><tbody>';
                data.data.forEach(asistencia => {
                    html += `<tr>
                                <td>${escapeHtml(asistencia.nombre_materia)}</td>
                                <td>${asistencia.fecha}</td>
                                <td>${asistencia.hora}</td>
                             </tr>`;
                });
                html += '</tbody></table></div>';
                // Paginación
                html += '<div class="pagination">';
                if (currentPage > 1) html += `<button class="btn-paginar" data-page="${currentPage-1}">Anterior</button>`;
                html += `<span>Página ${currentPage} de ${totalPages}</span>`;
                if (currentPage < totalPages) html += `<button class="btn-paginar" data-page="${currentPage+1}">Siguiente</button>`;
                html += ` <select id="limit-select">
                            <option value="10" ${limit === 10 ? 'selected' : ''}>10 por página</option>
                            <option value="25" ${limit === 25 ? 'selected' : ''}>25 por página</option>
                            <option value="50" ${limit === 50 ? 'selected' : ''}>50 por página</option>
                         </select>`;
                html += '</div>';
                container.innerHTML = html;

                document.querySelectorAll('.btn-paginar').forEach(btn => {
                    btn.addEventListener('click', () => cargarAsistencias(parseInt(btn.dataset.page)));
                });
                const limitSelect = document.getElementById('limit-select');
                if (limitSelect) {
                    limitSelect.addEventListener('change', (e) => {
                        limit = parseInt(e.target.value);
                        currentPage = 1;
                        cargarAsistencias(1);
                    });
                }
            } else {
                container.innerHTML = '<p class="error">Error: ' + (data.message || 'No se pudieron cargar las asistencias') + '</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            const container = document.getElementById('asistencias-container');
            container.innerHTML = '<p class="error">Error de conexión con el servidor.</p>';
        });
}

function cargarMaterias() {
    fetch('../propiedades/obtener_materias_alumno.php')
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success' && data.data.length > 0) {
                const select = document.getElementById('filtro-materia');
                select.innerHTML = '<option value="">Todas</option>';
                data.data.forEach(m => {
                    const option = document.createElement('option');
                    option.value = m.id;
                    option.textContent = m.nombre_materia;
                    select.appendChild(option);
                });
            }
        })
        .catch(err => console.error('Error cargando materias:', err));
}

document.addEventListener('DOMContentLoaded', () => {
    cargarMaterias();
    cargarAsistencias(1);

    const btnFiltrar = document.getElementById('btn-filtrar');
    if (btnFiltrar) {
        btnFiltrar.addEventListener('click', () => {
            filtroMateria = document.getElementById('filtro-materia').value;
            fechaDesde = document.getElementById('fecha-desde').value;
            fechaHasta = document.getElementById('fecha-hasta').value;
            currentPage = 1;
            cargarAsistencias(1);
        });
    }
});