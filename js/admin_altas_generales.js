(function () {
    // Función para mostrar mensajes (fallback a alert si no existe mostrarNotificacion)
    function mostrarMensaje(mensaje, tipo, onClose) {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion(mensaje, tipo, onClose);
        } else {
            alert(mensaje);
            if (onClose) onClose();
        }
    }

    function cargarCarreras(selectElement) {
        fetch('../propiedades/obtener_carreras.php')
            .then(r => r.json())
            .then(j => {
                if (j.data) {
                    selectElement.innerHTML = '<option value="" disabled selected>-- Seleccione una carrera --</option>';
                    j.data.forEach(c => {
                        const option = document.createElement('option');
                        option.value = c.id;
                        option.textContent = c.nombre_carrera;
                        selectElement.appendChild(option);
                    });
                }
            });
    }

    function crearModal(tipo) {
        const modal = document.createElement('div');
        modal.className = 'modal-fijo';

        const fondo = document.createElement('div');
        fondo.className = 'modal-fondo';

        const contenido = document.createElement('div');
        contenido.className = 'modal-contenido';
        contenido.style.maxWidth = '350px';

        const btnCerrar = document.createElement('button');
        btnCerrar.textContent = '✕';
        btnCerrar.className = 'modal-cerrar';

        let titulo = '', camposHTML = '';

        if (tipo === 'grupo') {
            titulo = 'Dar de Alta Grupo';
            let añoOptions = '';
            for (let i = 1; i <= 4; i++) añoOptions += `<option value="${i}">Año ${i}</option>`;
            let aulaOptions = '';
            for (let i = 1; i <= 10; i++) aulaOptions += `<option value="${i}">Aula ${i}</option>`;
            camposHTML = `
                <div class="campo-formulario"><label>Carrera:</label><select id="modal-carrera" required></select></div>
                <div class="campo-formulario"><label>Año:</label><select id="modal-año" required>${añoOptions}</select></div>
                <div class="campo-formulario"><label>Aula:</label><select id="modal-aula" required>${aulaOptions}</select></div>
            `;
            setTimeout(() => cargarCarreras(modal.querySelector('#modal-carrera')), 0);
        }
        else if (tipo === 'carrera') {
            titulo = 'Dar de Alta Carrera';
            camposHTML = `<div class="campo-formulario"><label>Nombre de la carrera:</label><input type="text" id="modal-nombre" required></div>`;
        }
        else if (tipo === 'materia') {
            titulo = 'Dar de Alta Materia';
            let semestreOpts = '';
            for (let i = 1; i <= 8; i++) semestreOpts += `<option value="${i}">Semestre ${i}</option>`;
            camposHTML = `
                <div class="campo-formulario"><label>Nombre de la materia:</label><input type="text" id="modal-nombre" required></div>
                <div class="campo-formulario"><label>Carrera:</label><select id="modal-carrera" required><option value="">Cargando carreras...</option></select></div>
                <div class="campo-formulario"><label>Semestre:</label><select id="modal-semestre" required>${semestreOpts}</select></div>
            `;
            setTimeout(() => cargarCarreras(modal.querySelector('#modal-carrera')), 0);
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
        document.body.appendChild(modal);

        const cerrarModal = () => modal.remove();
        btnCerrar.addEventListener('click', cerrarModal);
        fondo.addEventListener('click', cerrarModal);
        const btnCancelar = contenido.querySelector('.modal-cancelar');
        if (btnCancelar) btnCancelar.addEventListener('click', cerrarModal);

        const form = contenido.querySelector('form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            let payload;
            if (tipo === 'grupo') {
                const año = modal.querySelector('#modal-año').value;
                const aula = modal.querySelector('#modal-aula').value;
                const carrera_id = modal.querySelector('#modal-carrera').value;
                if (!año || !aula || !carrera_id) {
                    mostrarMensaje('Todos los campos son obligatorios', 'error');
                    return;
                }
                payload = { año: parseInt(año), aula: parseInt(aula), carrera_id: parseInt(carrera_id) };
            }
            else if (tipo === 'carrera') {
                const nombre = modal.querySelector('#modal-nombre').value;
                if (!nombre) {
                    mostrarMensaje('El nombre de la carrera es obligatorio', 'error');
                    return;
                }
                payload = { nombre_carrera: nombre };
            }
            else if (tipo === 'materia') {
                const nombre = modal.querySelector('#modal-nombre').value;
                const carrera_id = modal.querySelector('#modal-carrera').value;
                const semestre = modal.querySelector('#modal-semestre').value;
                if (!nombre || !carrera_id || !semestre) {
                    mostrarMensaje('Todos los campos son obligatorios', 'error');
                    return;
                }
                payload = { nombre_materia: nombre, carrera_id: parseInt(carrera_id), semestre: parseInt(semestre) };
            } else {
                mostrarMensaje('Tipo no válido', 'error');
                return;
            }

            try {
                const response = await fetch('../propiedades/alta_' + tipo + '.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const r = await response.json();
                if (r.status === 'success') {
                    mostrarMensaje(r.message, 'success', () => location.reload());
                    modal.remove();
                } else {
                    mostrarMensaje(r.message, 'error');
                }
            } catch (err) {
                console.error(err);
                mostrarMensaje('Error de conexión con el servidor', 'error');
            }
        });
    }

    // Asignar eventos solo a los enlaces que no sean los botones de limpieza
    document.querySelectorAll('.alta__categorias__categoria').forEach(enlace => {
        // Ignorar los botones de limpieza manual (primer y segundo periodo)
        if (enlace.id === 'btnPrimerPeriodo' || enlace.id === 'btnSegundoPeriodo') {
            return;
        }
        enlace.addEventListener('click', function (e) {
            e.preventDefault();
            const tipo = this.getAttribute('data-tipo');
            const previo = document.querySelector('.modal-fijo');
            if (previo) previo.remove();
            crearModal(tipo);
        });
    });
})();