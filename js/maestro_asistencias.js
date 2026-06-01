document.addEventListener('DOMContentLoaded', function () {
    // Elementos del DOM
    const carreraSelect = document.getElementById('filtro-carrera');
    const materiaSelect = document.getElementById('filtro-materia');
    const grupoSelect = document.getElementById('filtro-grupo');
    const btnFiltrar = document.getElementById('btn-filtrar');
    const fechaDesde = document.getElementById('fecha-desde');
    const fechaHasta = document.getElementById('fecha-hasta');
    const btnManual = document.getElementById('btn-registro-manual');
    const modalManual = document.getElementById('modal-manual');
    const cerrarManual = document.getElementById('cerrar-modal-manual');
    const formManual = document.getElementById('form-asistencia-manual');
    const selectCarrera = document.getElementById('select-carrera');
    const selectMateriaManual = document.getElementById('select-materia-manual');
    const selectAlumno = document.getElementById('select-alumno');

    let currentPage = 1;
    let limit = 10;
    let totalPages = 1;
    let materiaSeleccionada = null;
    let fechaDesdeVal = '';
    let fechaHastaVal = '';

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>]/g, function (m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    function mostrarMensaje(container, mensaje) {
        container.innerHTML = `<div class="no-data">${escapeHtml(mensaje)}</div>`;
    }

    function cargarAsistencias(page) {
        if (!materiaSeleccionada) {
            const container = document.getElementById('asistencias-container');
            mostrarMensaje(container, 'Seleccione una materia y rango de fechas para ver asistencias.');
            return;
        }

        let url = `../propiedades/obtener_asistencias_maestro.php?materia_id=${materiaSeleccionada}&page=${page}&limit=${limit}`;
        if (fechaDesdeVal) url += `&fecha_desde=${fechaDesdeVal}`;
        if (fechaHastaVal) url += `&fecha_hasta=${fechaHastaVal}`;
        const grupoId = grupoSelect.value;
        if (grupoId) url += `&grupo_id=${grupoId}`;
        const carreraId = carreraSelect.value;
        if (carreraId) url += `&carrera_id=${carreraId}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('asistencias-container');
                if (data.status === 'success') {
                    totalPages = Math.ceil(data.total / limit);
                    currentPage = data.page;
                    const asistencias = data.asistencias;
                    if (!asistencias || asistencias.length === 0) {
                        mostrarMensaje(container, 'No hay asistencias registradas para los filtros seleccionados.');
                        return;
                    }

                    let html = '<div class="tabla-asistencias">';
                    html += '<table class="tabla-general">';
                    html += '<thead><tr><th>Alumno</th><th>Matrícula</th><th>Fecha</th><th>Hora</th><th>Tipo</th></tr></thead>';
                    html += '<tbody>';
                    asistencias.forEach(a => {
                        let tipoTexto = '';
                        if (a.tipo === 'escaneo') tipoTexto = 'Escáner';
                        else if (a.tipo === 'justificante') tipoTexto = 'Justificante';
                        else if (a.tipo === 'manual') tipoTexto = 'Manual';
                        else if (a.tipo === 'ausente') tipoTexto = 'Falta';
                        else tipoTexto = a.tipo;

                        html += `<tr>
                                    <td>${escapeHtml(a.apellido)} ${escapeHtml(a.nombre)}</td>
                                    <td>${escapeHtml(a.matricula)}</td>
                                    <td>${a.fecha}</td>
                                    <td>${a.hora}</td>
                                    <td>${tipoTexto}</td>
                                 </tr>`;
                    });
                    html += '</tbody></table></div>';
                    // Paginación
                    html += '<div class="pagination">';
                    if (currentPage > 1) html += `<button class="btn-paginar" data-page="${currentPage - 1}">Anterior</button>`;
                    html += `<span>Página ${currentPage} de ${totalPages}</span>`;
                    if (currentPage < totalPages) html += `<button class="btn-paginar" data-page="${currentPage + 1}">Siguiente</button>`;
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
                    mostrarMensaje(container, 'Error: ' + (data.message || 'No se pudieron cargar las asistencias.'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const container = document.getElementById('asistencias-container');
                mostrarMensaje(container, 'Error de conexión con el servidor.');
            });
    }

    // ==================== FILTROS EN CASCADA ====================
    function cargarMaterias(carreraId) {
        if (!carreraId) {
            materiaSelect.innerHTML = '<option value="">Primero seleccione una carrera</option>';
            materiaSelect.disabled = true;
            grupoSelect.innerHTML = '<option value="">Primero seleccione una materia</option>';
            grupoSelect.disabled = true;
            return;
        }
        materiaSelect.innerHTML = '<option value="">Cargando materias...</option>';
        materiaSelect.disabled = false;
        fetch(`../propiedades/obtener_materias_por_carrera_maestro.php?carrera_id=${carreraId}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data.length > 0) {
                    materiaSelect.innerHTML = '<option value="">Todas las materias</option>';
                    data.data.forEach(m => {
                        const option = document.createElement('option');
                        option.value = m.id;
                        option.textContent = `${m.nombre_materia} (Semestre ${m.semestre})`;
                        materiaSelect.appendChild(option);
                    });
                } else {
                    materiaSelect.innerHTML = '<option value="">No hay materias para esta carrera</option>';
                }
                grupoSelect.innerHTML = '<option value="">Primero seleccione una materia</option>';
                grupoSelect.disabled = true;
            })
            .catch(() => {
                materiaSelect.innerHTML = '<option value="">Error al cargar materias</option>';
                grupoSelect.innerHTML = '<option value="">Error</option>';
            });
    }

    function cargarGrupos(carreraId, materiaId) {
        if (!carreraId || !materiaId) {
            grupoSelect.innerHTML = '<option value="">Seleccione carrera y materia</option>';
            grupoSelect.disabled = true;
            return;
        }
        grupoSelect.innerHTML = '<option value="">Cargando grupos...</option>';
        grupoSelect.disabled = false;
        fetch(`../propiedades/obtener_grupos_por_materia_maestro.php?carrera_id=${carreraId}&materia_id=${materiaId}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data.length > 0) {
                    grupoSelect.innerHTML = '<option value="">Todos los grupos</option>';
                    data.data.forEach(g => {
                        const option = document.createElement('option');
                        option.value = g.id;
                        option.textContent = `Año: ${g.año}, Aula: ${g.aula}`;
                        grupoSelect.appendChild(option);
                    });
                } else {
                    grupoSelect.innerHTML = '<option value="">No hay grupos para esta materia</option>';
                }
            })
            .catch(() => {
                grupoSelect.innerHTML = '<option value="">Error al cargar grupos</option>';
            });
    }

    carreraSelect.addEventListener('change', function () {
        const carreraId = this.value;
        cargarMaterias(carreraId);
        grupoSelect.innerHTML = '<option value="">Primero seleccione una materia</option>';
        grupoSelect.disabled = true;
        materiaSeleccionada = null;
    });

    materiaSelect.addEventListener('change', function () {
        const carreraId = carreraSelect.value;
        const materiaId = this.value;
        if (carreraId && materiaId) {
            cargarGrupos(carreraId, materiaId);
        } else {
            grupoSelect.innerHTML = '<option value="">Seleccione carrera y materia</option>';
            grupoSelect.disabled = true;
        }
        materiaSeleccionada = materiaId;
    });

    btnFiltrar.addEventListener('click', function () {
        const materiaId = materiaSelect.value;
        if (!materiaId) {
            const container = document.getElementById('asistencias-container');
            mostrarMensaje(container, 'Debe seleccionar una materia para filtrar asistencias.');
            return;
        }
        materiaSeleccionada = materiaId;
        fechaDesdeVal = fechaDesde.value;
        fechaHastaVal = fechaHasta.value;
        currentPage = 1;
        cargarAsistencias(1);
    });

    // ==================== REGISTRO MANUAL ====================
    btnManual.addEventListener('click', () => {
        modalManual.style.display = 'flex';
        selectMateriaManual.innerHTML = '<option value="">Primero seleccione una carrera</option>';
        selectMateriaManual.disabled = true;
        selectAlumno.innerHTML = '<option value="">Primero seleccione una materia</option>';
        selectAlumno.disabled = true;
        fetch('../propiedades/obtener_carreras_por_maestro.php')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    selectCarrera.innerHTML = '<option value="">Seleccione una carrera</option>';
                    data.data.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.id;
                        opt.textContent = c.nombre_carrera;
                        selectCarrera.appendChild(opt);
                    });
                }
            });
    });

    selectCarrera.addEventListener('change', () => {
        const carreraId = selectCarrera.value;
        if (!carreraId) {
            selectMateriaManual.innerHTML = '<option value="">Primero seleccione una carrera</option>';
            selectMateriaManual.disabled = true;
            selectAlumno.innerHTML = '<option value="">Primero seleccione una materia</option>';
            selectAlumno.disabled = true;
            return;
        }
        fetch(`../propiedades/obtener_materias_por_carrera_maestro.php?carrera_id=${carreraId}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data.length > 0) {
                    selectMateriaManual.innerHTML = '<option value="">Seleccione una materia</option>';
                    data.data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.nombre_materia;
                        selectMateriaManual.appendChild(opt);
                    });
                    selectMateriaManual.disabled = false;
                } else {
                    selectMateriaManual.innerHTML = '<option value="">No hay materias para esta carrera</option>';
                    selectMateriaManual.disabled = true;
                }
                selectAlumno.innerHTML = '<option value="">Primero seleccione una materia</option>';
                selectAlumno.disabled = true;
            });
    });

    selectMateriaManual.addEventListener('change', () => {
        const materiaId = selectMateriaManual.value;
        if (!materiaId) {
            selectAlumno.innerHTML = '<option value="">Primero seleccione una materia</option>';
            selectAlumno.disabled = true;
            return;
        }
        fetch(`../propiedades/obtener_alumnos_por_materia.php?materia_id=${materiaId}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data.length > 0) {
                    selectAlumno.innerHTML = '<option value="">Seleccione un alumno</option>';
                    data.data.forEach(a => {
                        const opt = document.createElement('option');
                        opt.value = a.alumno_id;
                        opt.textContent = `${a.nombre} ${a.apellido} (${a.matricula})`;
                        selectAlumno.appendChild(opt);
                    });
                    selectAlumno.disabled = false;
                } else {
                    selectAlumno.innerHTML = '<option value="">No hay alumnos inscritos en esta materia</option>';
                    selectAlumno.disabled = true;
                }
            });
    });

    cerrarManual.addEventListener('click', () => {
        modalManual.style.display = 'none';
    });
    modalManual.querySelector('.modal-qr-overlay').addEventListener('click', () => {
        modalManual.style.display = 'none';
    });

    formManual.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(formManual);
        formData.delete('carrera_id');
        fetch('../propiedades/registrar_asistencia_manual.php', {
            method: 'POST',
            body: formData
        })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.status === 'success') {
                    modalManual.style.display = 'none';
                    if (materiaSeleccionada) {
                        cargarAsistencias(1);
                    }
                }
            })
            .catch(() => alert('Error al registrar asistencia manual'));
    });
});