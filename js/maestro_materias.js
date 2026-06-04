document.addEventListener('DOMContentLoaded', function() {
    let intervaloQR = null;

    // Cabeceras de carrera
    document.querySelectorAll('.carrera-header').forEach(header => {
        header.addEventListener('click', function(e) {
            e.stopPropagation();
            const carreraItem = this.closest('.carrera-item');
            const materiasLista = carreraItem.querySelector('.materias-lista');
            if (!materiasLista) return;
            const isActive = materiasLista.classList.contains('activo');
            document.querySelectorAll('.materias-lista.activo').forEach(lista => {
                lista.classList.remove('activo');
                lista.closest('.carrera-item').querySelector('.carrera-header').classList.remove('activo');
            });
            if (!isActive) {
                materiasLista.classList.add('activo');
                this.classList.add('activo');
                if (materiasLista.innerHTML === '') {
                    const carreraId = carreraItem.getAttribute('data-carrera-id');
                    cargarMaterias(carreraId, materiasLista);
                }
            } else {
                materiasLista.classList.remove('activo');
                this.classList.remove('activo');
            }
        });
    });

    function cargarMaterias(carreraId, container) {
        fetch(`../propiedades/obtener_materias_por_carrera_maestro.php?carrera_id=${carreraId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.data.length) {
                    let html = '';
                    data.data.forEach(materia => {
                        html += `
                            <div class="materia-item" data-materia-id="${materia.id}" data-carrera-id="${carreraId}">
                                <div class="materia-header">
                                    <span>${escapeHtml(materia.nombre_materia)} (Semestre ${materia.semestre || '?'})</span>
                                    <span class="icono">▼</span>
                                </div>
                                <div class="grupos-lista" data-materia-id="${materia.id}"></div>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                    container.querySelectorAll('.materia-header').forEach(matHeader => {
                        matHeader.addEventListener('click', function(e) {
                            e.stopPropagation();
                            const materiaItem = this.closest('.materia-item');
                            const gruposLista = materiaItem.querySelector('.grupos-lista');
                            if (!gruposLista) return;
                            const isActive = gruposLista.classList.contains('activo');
                            document.querySelectorAll('.grupos-lista.activo').forEach(lista => {
                                lista.classList.remove('activo');
                                lista.closest('.materia-item').querySelector('.materia-header').classList.remove('activo');
                            });
                            if (!isActive) {
                                gruposLista.classList.add('activo');
                                this.classList.add('activo');
                                if (gruposLista.innerHTML === '') {
                                    const materiaId = materiaItem.getAttribute('data-materia-id');
                                    const carreraId = materiaItem.getAttribute('data-carrera-id');
                                    cargarGrupos(carreraId, materiaId, gruposLista);
                                }
                            } else {
                                gruposLista.classList.remove('activo');
                                this.classList.remove('activo');
                            }
                        });
                    });
                } else {
                    container.innerHTML = '<p class="no-materias">No hay materias asignadas para esta carrera.</p>';
                }
            })
            .catch(() => container.innerHTML = '<p class="error">Error al cargar materias.</p>');
    }

    function cargarGrupos(carreraId, materiaId, container) {
        fetch(`../propiedades/obtener_grupos_por_materia_maestro.php?carrera_id=${carreraId}&materia_id=${materiaId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.data.length) {
                    let html = '';
                    data.data.forEach(grupo => {
                        html += `
                            <div class="grupo-card">
                                <span>Grupo: ${grupo.año}° - Aula ${grupo.aula}</span>
                                <button class="btn-generar-qr" data-materia-id="${materiaId}" data-grupo-id="${grupo.id}" data-materia-nombre="${escapeHtml(data.materia_nombre)}">Generar QR</button>
                                <button class="btn-cerrar-clase" data-materia-id="${materiaId}" data-grupo-id="${grupo.id}" style="display:none;">Cerrar clase</button>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                    container.querySelectorAll('.btn-generar-qr').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const materiaId = btn.getAttribute('data-materia-id');
                            const grupoId = btn.getAttribute('data-grupo-id');
                            const materiaNombre = btn.getAttribute('data-materia-nombre');
                            if (!materiaId || !grupoId) {
                                console.error('Faltan datos', { materiaId, grupoId });
                                alert('Error: faltan datos para generar el QR');
                                return;
                            }
                            generarQR(materiaId, grupoId, materiaNombre, container);
                        });
                    });
                } else {
                    container.innerHTML = '<p class="no-grupos">No hay grupos asignados para esta materia.</p>';
                }
            })
            .catch(() => container.innerHTML = '<p class="error">Error al cargar grupos.</p>');
    }

    function generarQR(materiaId, grupoId, materiaNombre, container) {
        fetch(`../propiedades/generar_qr.php?materia_id=${materiaId}&grupo_id=${grupoId}&materia_nombre=${encodeURIComponent(materiaNombre)}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    mostrarModalQR(data.qr_url, materiaId, grupoId, materiaNombre);
                    const btnCerrar = container.querySelector(`.btn-cerrar-clase[data-materia-id="${materiaId}"][data-grupo-id="${grupoId}"]`);
                    if (btnCerrar) {
                        btnCerrar.style.display = 'inline-block';
                        btnCerrar.onclick = () => cerrarClase(materiaId, grupoId, container);
                    }
                } else {
                    alert('Error al generar QR: ' + data.message);
                }
            })
            .catch(() => alert('Error de conexión al generar QR'));
    }

    function mostrarModalQR(initialQrUrl, materiaId, grupoId, materiaNombre) {
        // Limpiar modal anterior e intervalo
        const modalExistente = document.getElementById('modal-qr');
        if (modalExistente) {
            if (intervaloQR) clearInterval(intervaloQR);
            modalExistente.remove();
        }

        // Crear modal
        const modal = document.createElement('div');
        modal.id = 'modal-qr';
        modal.className = 'modal-qr';
        modal.innerHTML = `
            <div class="modal-qr-overlay"></div>
            <div class="modal-qr-content">
                <h3>Código QR para</h3>
                <p><strong>${escapeHtml(materiaNombre)}</strong></p>
                <img id="qr-imagen-dinamica" src="${initialQrUrl}" alt="QR" style="width:250px; height:250px;">
                <p class="qr-note">El QR se actualiza cada 10 segundos. Escanea antes de que expire.</p>
                <button class="qr-cerrar">Cerrar</button>
            </div>
        `;
        document.body.appendChild(modal);

        const img = document.getElementById('qr-imagen-dinamica');
        img.onerror = function() {
            console.error('No se pudo cargar la imagen QR desde:', img.src);
            img.alt = 'Error al cargar QR';
        };

        // Función para actualizar la imagen del QR obteniendo una nueva URL del servidor
        function actualizarQR() {
            if (!modal.parentNode) {
                console.log('Modal cerrado, deteniendo actualización');
                if (intervaloQR) clearInterval(intervaloQR);
                return;
            }
            // Obtener nuevo QR desde el servidor
            fetch(`../propiedades/generar_qr.php?materia_id=${materiaId}&grupo_id=${grupoId}&materia_nombre=${encodeURIComponent(materiaNombre)}&_=${Date.now()}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        img.src = data.qr_url;
                        console.log('QR actualizado a:', data.qr_url);
                    } else {
                        console.error('Error al obtener nuevo QR:', data.message);
                    }
                })
                .catch(err => console.error('Error en la petición de actualización:', err));
        }

        // Iniciar intervalo cada 10 segundos
        if (intervaloQR) clearInterval(intervaloQR);
        intervaloQR = setInterval(actualizarQR, 10000);

        // Cerrar modal
        const cerrarBtn = modal.querySelector('.qr-cerrar');
        const overlay = modal.querySelector('.modal-qr-overlay');
        const cerrarModal = () => {
            if (intervaloQR) clearInterval(intervaloQR);
            modal.remove();
        };
        cerrarBtn.addEventListener('click', cerrarModal);
        overlay.addEventListener('click', cerrarModal);
    }

    function cerrarClase(materiaId, grupoId, container) {
        if (!confirm('¿Estás seguro de cerrar la clase? Se marcarán faltas para los alumnos que no hayan registrado asistencia.')) return;
        fetch('../propiedades/cerrar_clase.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `materia_id=${materiaId}&grupo_id=${grupoId}`
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') {
                const btnCerrar = container.querySelector(`.btn-cerrar-clase[data-materia-id="${materiaId}"][data-grupo-id="${grupoId}"]`);
                if (btnCerrar) btnCerrar.style.display = 'none';
            }
        })
        .catch(() => alert('Error al cerrar la clase'));
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
    }
});