(function() {
    // Función auxiliar para mostrar mensajes (fallback a alert si no existe mostrarNotificacion)
    function mostrarMensaje(mensaje, tipo, onClose) {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion(mensaje, tipo, onClose);
        } else {
            alert(mensaje);
            if (onClose) onClose();
        }
    }

    function ready(fn) {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
        else fn();
    }

    ready(function() {
        const enlaces = document.querySelectorAll('.alta__categorias__categoria');
        enlaces.forEach(enlace => {
            enlace.addEventListener('click', function(event) {
                event.preventDefault();
                const href = this.getAttribute('href');
                let tipo = '';
                if (href === 'alta-alumno') tipo = 'alumno';
                else if (href === 'alta-alumno-carrera') tipo = 'alumno_carrera';
                else if (href === 'alta-alumno-materia') tipo = 'alumno_materia';
                else if (href === 'alta-alumno-grupo') tipo = 'alumno_grupo';
                else return;

                const modalExistente = document.querySelector('.modal-alumno');
                if (modalExistente) modalExistente.remove();

                const modal = crearModal(tipo);
                document.body.appendChild(modal);
                const primerInput = modal.querySelector('input, select');
                if (primerInput) primerInput.focus();

                modal.querySelector('.modal-fondo').addEventListener('click', e => { if (e.target === this) cerrarModal(modal); });
                modal.querySelector('.modal-cerrar').addEventListener('click', () => cerrarModal(modal));

                const form = modal.querySelector('form');
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const datos = new FormData(form);
                    const payload = {};
                    datos.forEach((value, key) => { payload[key] = value; });

                    let url = '';
                    switch(tipo) {
                        case 'alumno': url = '../propiedades/alta_alumno.php'; break;
                        case 'alumno_carrera': url = '../propiedades/alta_alumno_carrera.php'; break;
                        case 'alumno_materia': url = '../propiedades/alta_alumno_materia.php'; break;
                        case 'alumno_grupo': url = '../propiedades/alta_alumno_grupo.php'; break;
                    }
                    fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            mostrarMensaje(data.message, 'success', () => location.reload());
                            cerrarModal(modal);
                        } else {
                            mostrarMensaje(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        mostrarMensaje('Ocurrió un error al guardar', 'error');
                    });
                });
            });
        });

        function crearModal(tipo) {
            const modal = document.createElement('div');
            modal.className = 'modal-alumno';
            const fondo = document.createElement('div');
            fondo.className = 'modal-fondo';
            const contenido = document.createElement('div');
            contenido.className = 'modal-contenido';
            const btnCerrar = document.createElement('button');
            btnCerrar.textContent = '✕';
            btnCerrar.className = 'modal-cerrar';

            let titulo = '', camposHTML = '';
            switch(tipo) {
                case 'alumno':
                    titulo = 'Dar de Alta Alumno';
                    camposHTML = `
                        <div class="campo-formulario"><label>Nombre:</label><input type="text" name="nombre" required></div>
                        <div class="campo-formulario"><label>Apellido:</label><input type="text" name="apellido" required></div>
                        <div class="campo-formulario"><label>Email:</label><input type="email" name="email" required></div>
                        <div class="campo-formulario"><label>Matrícula:</label><input type="text" name="matricula" required></div>
                        <div class="campo-formulario"><label>Teléfono (opcional):</label><input type="tel" name="telefono"></div>
                    `;
                    break;
                case 'alumno_carrera':
                    titulo = 'Inscribir Alumno en Carrera';
                    camposHTML = `
                        <div class="campo-formulario"><label>Alumno:</label><select id="select-alumno" name="alumno_id" required><option value="">Cargando alumnos...</option></select></div>
                        <div class="campo-formulario"><label>Carrera:</label><select id="select-carrera" name="carrera_id" required><option value="">Cargando carreras...</option></select></div>
                        <div class="campo-formulario"><label>Año de inscripción:</label><input type="number" name="anio" value="2026" required></div>
                    `;
                    break;
                case 'alumno_materia':
                    titulo = 'Inscribir Alumno en Materia';
                    camposHTML = `
                        <div class="campo-formulario"><label>Alumno:</label><select id="select-alumno-materia" name="alumno_id" required><option value="">Cargando alumnos...</option></select></div>
                        <div class="campo-formulario"><label>Materia:</label><select id="select-materia" name="materia_id" required><option value="">Primero seleccione un alumno</option></select></div>
                    `;
                    break;
                case 'alumno_grupo':
                    titulo = 'Asignar Alumno a Grupo';
                    camposHTML = `
                        <div class="campo-formulario"><label>Alumno:</label><select id="select-alumno-grupo" name="alumno_id" required><option value="">Cargando alumnos...</option></select></div>
                        <div class="campo-formulario"><label>Grupo:</label><select id="select-grupo" name="grupo_id" required><option value="">Cargando grupos...</option></select></div>
                    `;
                    break;
                default:
                    titulo = 'Alta';
                    camposHTML = '<p>Funcionalidad no implementada</p>';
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

            // Cargar selects según tipo
            if (tipo === 'alumno_carrera') {
                const selectAlumno = contenido.querySelector('#select-alumno');
                const selectCarrera = contenido.querySelector('#select-carrera');
                fetch('../propiedades/obtener_alumnos.php').then(r=>r.json()).then(data=>{
                    if(data.status==='success'){ selectAlumno.innerHTML='<option value="">Seleccione un alumno</option>'; data.data.forEach(a=>selectAlumno.innerHTML+=`<option value="${a.usuarios_id}">${a.nombre} ${a.apellido} (${a.matricula})</option>`); }
                });
                fetch('../propiedades/obtener_carreras.php').then(r=>r.json()).then(data=>{
                    if(data.status==='success'){ selectCarrera.innerHTML='<option value="">Seleccione una carrera</option>'; data.data.forEach(c=>selectCarrera.innerHTML+=`<option value="${c.id}">${c.nombre_carrera}</option>`); }
                });
            } else if (tipo === 'alumno_materia') {
                const selectAlumno = contenido.querySelector('#select-alumno-materia');
                const selectMateria = contenido.querySelector('#select-materia');
                fetch('../propiedades/obtener_alumnos.php').then(r=>r.json()).then(data=>{
                    if(data.status==='success'){ selectAlumno.innerHTML='<option value="">Seleccione un alumno</option>'; data.data.forEach(a=>{const opt=document.createElement('option');opt.value=a.usuarios_id;opt.textContent=`${a.nombre} ${a.apellido} (${a.matricula})`;selectAlumno.appendChild(opt);}); }
                });
                selectAlumno.addEventListener('change', function() {
                    const alumnoId = this.value;
                    if (!alumnoId) { selectMateria.innerHTML = '<option value="">Primero seleccione un alumno</option>'; return; }
                    selectMateria.innerHTML = '<option value="">Cargando materias...</option>';
                    fetch(`../propiedades/obtener_materias_por_alumno.php?alumno_id=${alumnoId}`)
                        .then(r=>r.json())
                        .then(data=>{
                            if(data.status==='success' && data.data.length>0){
                                selectMateria.innerHTML = '<option value="">Seleccione una materia</option>';
                                data.data.forEach(m=>{const opt=document.createElement('option');opt.value=m.id;opt.textContent=`${m.nombre_materia} (Semestre ${m.semestre})`;selectMateria.appendChild(opt);});
                            } else { selectMateria.innerHTML = '<option value="">No hay materias disponibles</option>'; }
                        });
                });
            } else if (tipo === 'alumno_grupo') {
                const selectAlumno = contenido.querySelector('#select-alumno-grupo');
                const selectGrupo = contenido.querySelector('#select-grupo');
                fetch('../propiedades/obtener_alumnos.php').then(r=>r.json()).then(data=>{
                    if(data.status==='success'){ selectAlumno.innerHTML='<option value="">Seleccione un alumno</option>'; data.data.forEach(a=>selectAlumno.innerHTML+=`<option value="${a.usuarios_id}">${a.nombre} ${a.apellido} (${a.matricula})</option>`); }
                });
                fetch('../propiedades/obtener_grupos.php').then(r=>r.json()).then(data=>{
                    if(data.status==='success'){ selectGrupo.innerHTML='<option value="">Seleccione un grupo</option>'; data.data.forEach(g=>selectGrupo.innerHTML+=`<option value="${g.id}">Año: ${g.año}, Aula: ${g.aula}</option>`); }
                });
            }
            return modal;
        }

        function cerrarModal(modal) {
            if (modal && modal.parentNode) modal.remove();
        }
    });
})();