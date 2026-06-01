(function() {
    function ready(fn) {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
        else fn();
    }

    // Función auxiliar para mostrar mensajes (fallback a alert si no existe mostrarNotificacion)
    function mostrarMensaje(mensaje, tipo, onClose) {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion(mensaje, tipo, onClose);
        } else {
            alert(mensaje);
            if (onClose) onClose();
        }
    }

    function cargarMaestros(selectElement) {
        fetch('../propiedades/obtener_maestros.php')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    selectElement.innerHTML = '<option value="">Seleccione un maestro</option>';
                    data.data.forEach(m => {
                        const option = document.createElement('option');
                        option.value = m.usuarios_id;
                        option.textContent = `${m.nombre} ${m.apellido}`;
                        selectElement.appendChild(option);
                    });
                }
            });
    }

    function cargarCarreras(selectElement) {
        fetch('../propiedades/obtener_carreras.php')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    selectElement.innerHTML = '<option value="">Seleccione una carrera</option>';
                    data.data.forEach(c => {
                        const option = document.createElement('option');
                        option.value = c.id;
                        option.textContent = c.nombre_carrera;
                        selectElement.appendChild(option);
                    });
                }
            });
    }

    function cargarTodosGrupos(selectElement) {
        fetch('../propiedades/obtener_grupos.php')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    selectElement.innerHTML = '<option value="">Seleccione un grupo</option>';
                    data.data.forEach(g => {
                        const option = document.createElement('option');
                        option.value = g.id;
                        option.textContent = `Año: ${g.año}, Aula: ${g.aula}`;
                        selectElement.appendChild(option);
                    });
                }
            });
    }

    function cargarCarrerasPorMaestro(selectElement, maestroId) {
        if (!maestroId) {
            selectElement.innerHTML = '<option value="">Primero seleccione un maestro</option>';
            return;
        }
        fetch(`../propiedades/obtener_carreras_por_maestro.php?maestro_id=${maestroId}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data.length > 0) {
                    selectElement.innerHTML = '<option value="">Seleccione una carrera</option>';
                    data.data.forEach(c => {
                        const option = document.createElement('option');
                        option.value = c.id;
                        option.textContent = c.nombre_carrera;
                        selectElement.appendChild(option);
                    });
                } else {
                    selectElement.innerHTML = '<option value="">No hay carreras asignadas a este maestro</option>';
                }
            });
    }

    ready(function() {
        const enlaces = document.querySelectorAll('.alta__categorias__categoria');
        enlaces.forEach(enlace => {
            enlace.addEventListener('click', function(event) {
                event.preventDefault();
                const href = this.getAttribute('href');
                const texto = this.querySelector('h3')?.innerText || '';
                let tipo = '';
                if (href === 'alta-maestro') tipo = 'maestro';
                else if (href === 'alta-maestro-carrera') tipo = 'maestro_carrera';
                else if (href === 'alta-maestro-materia') tipo = 'maestro_materia';
                else return;

                const modalExistente = document.querySelector('.modal-maestro');
                if (modalExistente) modalExistente.remove();

                const modal = crearModal(tipo);
                document.body.appendChild(modal);
                const primerInput = modal.querySelector('input, select');
                if (primerInput) primerInput.focus();

                const form = modal.querySelector('form');
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const datos = new FormData(form);
                    const payload = {};
                    datos.forEach((value, key) => { payload[key] = value; });
                    let url = '';
                    switch(tipo) {
                        case 'maestro': url = '../propiedades/alta_maestro.php'; break;
                        case 'maestro_carrera': url = '../propiedades/alta_maestro_carrera.php'; break;
                        case 'maestro_materia': url = '../propiedades/alta_maestro_materia.php'; break;
                    }
                    fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.status === 'success') {
                            mostrarMensaje(data.message, 'success', () => location.reload());
                            modal.remove();
                        } else {
                            mostrarMensaje(data.message, 'error');
                        }
                    })
                    .catch(() => mostrarMensaje('Error al guardar', 'error'));
                });
            });
        });

        function crearModal(tipo) {
            const modal = document.createElement('div');
            modal.className = 'modal-maestro';
            const fondo = document.createElement('div');
            fondo.className = 'modal-fondo';
            const contenido = document.createElement('div');
            contenido.className = 'modal-contenido';
            contenido.style.maxWidth = '550px';
            const btnCerrar = document.createElement('button');
            btnCerrar.textContent = '✕';
            btnCerrar.className = 'modal-cerrar';

            let titulo = '', camposHTML = '';
            switch(tipo) {
                case 'maestro':
                    titulo = 'Dar de Alta Maestro';
                    camposHTML = `
                        <div class="campo-formulario"><label>Nombre:</label><input type="text" name="nombre" required></div>
                        <div class="campo-formulario"><label>Apellido:</label><input type="text" name="apellido" required></div>
                        <div class="campo-formulario"><label>Email:</label><input type="email" name="email" required></div>
                    `;
                    break;
                case 'maestro_carrera':
                    titulo = 'Asignar Maestro a Carrera';
                    camposHTML = `
                        <div class="campo-formulario"><label>Maestro:</label><select id="select-maestro" name="maestro_id" required><option>Cargando...</option></select></div>
                        <div class="campo-formulario"><label>Carrera:</label><select id="select-carrera" name="carrera_id" required><option>Cargando...</option></select></div>
                    `;
                    break;
                default:
                    titulo = 'Alta no implementada';
                    camposHTML = '<p>Funcionalidad en desarrollo.</p>';
            }

            contenido.innerHTML = `
                <h2 style="margin-top:0;">${titulo}</h2>
                <form>
                    ${camposHTML}
                    <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:20px;">
                        <button type="button" class="modal-cancelar">Cancelar</button>
                        <button type="submit" class="modal-guardar">Guardar</button>
                    </div>
                </form>
            `;
            contenido.prepend(btnCerrar);
            modal.appendChild(fondo);
            modal.appendChild(contenido);

            const cerrarModal = () => modal.remove();
            btnCerrar.addEventListener('click', cerrarModal);
            fondo.addEventListener('click', cerrarModal);
            const btnCancelar = contenido.querySelector('.modal-cancelar');
            if (btnCancelar) btnCancelar.addEventListener('click', cerrarModal);

            if (tipo === 'maestro_carrera') {
                const selectMaestro = contenido.querySelector('#select-maestro');
                const selectCarrera = contenido.querySelector('#select-carrera');
                cargarMaestros(selectMaestro);
                cargarCarreras(selectCarrera);
            }
            return modal;
        }
    });
})();