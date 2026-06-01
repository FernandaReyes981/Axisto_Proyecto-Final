<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    header('Location: ../../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | MAESTROS</title>
    <link rel="shortcut icon" href="/img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/normalize.css">
    <link rel="stylesheet" href="/css/global.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<header class="encabezado">
    <img class="encabezado__logo" src="/img/axisto_logo.png" alt="Axisto">
    <button class="btn-toggle" id="toggleModo"><img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo"></button>
</header>
<main class="contenedor">
    <div class="menu-lateral">
        <aside class="menu-lateral__contenido">
            <div class="perfil"><svg class="icon icon-tabler" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 21v-2a4 4 0 0 1 4 -4h2"/><path d="M22 16c0 4 -2.5 6 -3.5 6s-3.5 -2 -3.5 -6c1 0 2.5 -.5 3.5 -1.5c1 1 2.5 1.5 3.5 1.5"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/></svg><div class="perfil__bienvenida"><h2>Administrador</h2></div></div>
            <nav class="menu-lateral__navegacion">
                <a href="admin.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg><span>inicio</span></a>
                <a href="admin_maestros.php" class="menu-lateral__navegacion__link menu-lateral__navegacion__link--activo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 19h-3a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v11a1 1 0 0 1 -1 1"/><path d="M12 14a2 2 0 1 0 4.001 -.001a2 2 0 0 0 -4.001 .001"/><path d="M17 19a2 2 0 0 0 -2 -2h-2a2 2 0 0 0 -2 2"/></svg><span>panel maestros</span></a>
                <a href="admin_alumnos.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6"/><path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4"/></svg><span>panel alumnos</span></a>
                <a href="admin_consultas.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><circle cx="10" cy="14" r="3"/><line x1="12.5" y1="16.5" x2="15" y2="19"/></svg><span>consultar altas</span></a>
            </nav>
            <div class="botones"><a href="../cerrar_sesion.php" class="cerrar-sesion">salir<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg></a></div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad"><img class="facultad__logo" src="/img/FIC.png" alt="facultad"><div class="facultad__titulo"><h2>Facultad de Informática de Culiacán</h2></div></div>
        <div class="metricas-admin">
            <section class="tarjeta-metrica">
                <article class="tarjeta-metrica__campo"><h3>maestros</h3><h2 id="total-maestros">...</h2></article>
                <article class="tarjeta-metrica__campo"><h3>carreras</h3><h2 id="total-carreras">...</h2></article>
                <article class="tarjeta-metrica__campo"><h3>materias</h3><h2 id="total-materias">...</h2></article>
                <article class="tarjeta-metrica__campo"><h3>grupos</h3><h2 id="total-grupos">...</h2></article>
            </section>
        </div>
        <div class="alta">
            <h2 class="alta__texto">Altas Maestros</h2>
            <div class="alta__categorias">
                <a class="alta__categorias__categoria" href="alta-maestro"><h3>Dar de Alta Maestros</h3></a>
                <a class="alta__categorias__categoria" href="alta-maestro-carrera"><h3>Dar de Alta Maestro en Carrera</h3></a>
                <a class="alta__categorias__categoria" href="#" id="btnAsignarMateria"><h3>Asignar Materia a Maestro</h3></a>
                <a class="alta__categorias__categoria" href="#" id="btnAsignarGrupoConMaterias"><h3>Asignar Maestro a Grupo (con materias)</h3></a>
            </div>
        </div>
    </div>
</main>
<script src="/js/modooscuro.js"></script>
<script src="/js/admin_altas_maestros.js"></script>
<script src="/js/admin_maestros_totales.js"></script>
<script src="/js/notificaciones.js"></script>
<script>
function cerrarModalMaestros(modal) {
    if (modal && modal.parentNode) modal.remove();
}
function crearModalMaestros(titulo) {
    const prev = document.querySelector('.modal-fijo');
    if (prev) prev.remove();
    const modal = document.createElement('div');
    modal.className = 'modal-fijo';
    const fondo = document.createElement('div');
    fondo.className = 'modal-fondo';
    const contenido = document.createElement('div');
    contenido.className = 'modal-contenido';
    const btnCerrar = document.createElement('button');
    btnCerrar.textContent = '✕';
    btnCerrar.className = 'modal-cerrar';
    const tituloElem = document.createElement('h2');
    tituloElem.textContent = titulo;
    tituloElem.style.marginTop = '0';
    contenido.appendChild(tituloElem);
    contenido.appendChild(btnCerrar);
    modal.appendChild(fondo);
    modal.appendChild(contenido);
    document.body.appendChild(modal);
    btnCerrar.onclick = () => cerrarModalMaestros(modal);
    fondo.onclick = () => cerrarModalMaestros(modal);
    return modal;
}
function mostrarModalAsignarMateria() {
    const modal = crearModalMaestros('Asignar materia a maestro');
    const contenido = modal.querySelector('.modal-contenido');
    const divMaestro = document.createElement('div');
    divMaestro.className = 'campo-formulario';
    divMaestro.innerHTML = '<label>Maestro</label><select id="selMaestro" required></select>';
    const divMateria = document.createElement('div');
    divMateria.className = 'campo-formulario';
    divMateria.innerHTML = '<label>Materia</label><select id="selMateria" required></select>';
    contenido.appendChild(divMaestro);
    contenido.appendChild(divMateria);
    const divBotones = document.createElement('div');
    divBotones.className = 'acciones-modal';
    divBotones.style.display = 'flex';
    divBotones.style.justifyContent = 'flex-end';
    divBotones.style.gap = '12px';
    divBotones.style.marginTop = '20px';
    const btnCancelar = document.createElement('button');
    btnCancelar.textContent = 'Cancelar';
    btnCancelar.className = 'modal-cancelar';
    const btnGuardar = document.createElement('button');
    btnGuardar.textContent = 'Guardar';
    btnGuardar.className = 'modal-guardar';
    divBotones.appendChild(btnCancelar);
    divBotones.appendChild(btnGuardar);
    contenido.appendChild(divBotones);
    btnCancelar.onclick = () => cerrarModalMaestros(modal);
    btnGuardar.onclick = () => {
        const maestro = document.getElementById('selMaestro').value;
        const materia = document.getElementById('selMateria').value;
        if (!maestro || !materia) {
            mostrarNotificacion('Complete todos los campos', 'error');
            return;
        }
        fetch('../propiedades/alta_maestro_materia.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ maestro_id: maestro, materia_id: materia })
        })
        .then(r => r.json())
        .then(res => {
            mostrarNotificacion(res.message, res.status === 'success' ? 'success' : 'error');
            if (res.status === 'success') cerrarModalMaestros(modal);
        })
        .catch(() => mostrarNotificacion('Error de conexión', 'error'));
    };
    fetch('../propiedades/obtener_maestros.php')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('selMaestro');
            sel.innerHTML = '<option value="">Seleccione...</option>';
            data.data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.usuarios_id;
                opt.textContent = `${m.nombre} ${m.apellido}`;
                sel.appendChild(opt);
            });
        });
    fetch('../propiedades/obtener_materias.php')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('selMateria');
            sel.innerHTML = '<option value="">Seleccione...</option>';
            data.data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.id;
                opt.textContent = m.nombre_materia;
                sel.appendChild(opt);
            });
        });
}
function mostrarModalAsignarGrupo() {
    const modal = crearModalMaestros('Asignar maestro a grupo');
    const contenido = modal.querySelector('.modal-contenido');
    const divMaestro = document.createElement('div');
    divMaestro.className = 'campo-formulario';
    divMaestro.innerHTML = '<label>Maestro</label><select id="selMaestroGrupo" required></select>';
    const divGrupo = document.createElement('div');
    divGrupo.className = 'campo-formulario';
    divGrupo.innerHTML = '<label>Grupo</label><select id="selGrupo" required></select>';
    const divMaterias = document.createElement('div');
    divMaterias.id = 'materiasContainer';
    divMaterias.className = 'campo-formulario';
    divMaterias.innerHTML = '<p style="color:gray;">Seleccione un maestro para ver sus materias.</p>';
    contenido.appendChild(divMaestro);
    contenido.appendChild(divGrupo);
    contenido.appendChild(divMaterias);
    const divBotones = document.createElement('div');
    divBotones.className = 'acciones-modal';
    divBotones.style.display = 'flex';
    divBotones.style.justifyContent = 'flex-end';
    divBotones.style.gap = '12px';
    divBotones.style.marginTop = '20px';
    const btnCancelar = document.createElement('button');
    btnCancelar.textContent = 'Cancelar';
    btnCancelar.className = 'modal-cancelar';
    const btnGuardar = document.createElement('button');
    btnGuardar.textContent = 'Guardar';
    btnGuardar.className = 'modal-guardar';
    divBotones.appendChild(btnCancelar);
    divBotones.appendChild(btnGuardar);
    contenido.appendChild(divBotones);
    btnCancelar.onclick = () => cerrarModalMaestros(modal);
    btnGuardar.onclick = () => {
        const maestro = document.getElementById('selMaestroGrupo').value;
        const grupo = document.getElementById('selGrupo').value;
        const checkboxes = document.querySelectorAll('#materiasContainer input:checked');
        const materias = Array.from(checkboxes).map(cb => cb.value);
        if (!maestro || !grupo || materias.length === 0) {
            mostrarNotificacion('Debe seleccionar maestro, grupo y al menos una materia.', 'error');
            return;
        }
        fetch('../propiedades/asignar_materias_a_grupo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ maestro_id: maestro, grupo_id: grupo, materias_ids: materias })
        })
        .then(r => r.json())
        .then(res => {
            mostrarNotificacion(res.message, res.status === 'success' ? 'success' : 'error');
            if (res.status === 'success') cerrarModalMaestros(modal);
        })
        .catch(() => mostrarNotificacion('Error de conexión', 'error'));
    };
    fetch('../propiedades/obtener_maestros.php')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('selMaestroGrupo');
            sel.innerHTML = '<option value="">Seleccione...</option>';
            data.data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.usuarios_id;
                opt.textContent = `${m.nombre} ${m.apellido}`;
                sel.appendChild(opt);
            });
        });
    fetch('../propiedades/obtener_grupos.php')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('selGrupo');
            sel.innerHTML = '<option value="">Seleccione...</option>';
            data.data.forEach(g => {
                const opt = document.createElement('option');
                opt.value = g.id;
                opt.textContent = `Año ${g.año} Aula ${g.aula}`;
                sel.appendChild(opt);
            });
        });
    document.getElementById('selMaestroGrupo').addEventListener('change', function() {
        const maestroId = this.value;
        const container = document.getElementById('materiasContainer');
        if (!maestroId) {
            container.innerHTML = '<p style="color:gray;">Seleccione un maestro para ver sus materias.</p>';
            return;
        }
        container.innerHTML = '<p>Cargando materias...</p>';
        fetch(`../propiedades/obtener_materias_maestro_sin_grupo.php?maestro_id=${maestroId}`)
            .then(r => r.json())
            .then(data => {
                if (data.data.length === 0) {
                    container.innerHTML = '<p style="color:red;">Este maestro no tiene materias asignadas. Use la opción "Asignar Materia a Maestro" primero.</p>';
                    return;
                }
                let html = '<label>Materias que impartirá en este grupo:</label><div style="max-height:200px; overflow-y:auto; border:1px solid #ddd; padding:8px; margin-top:5px;">';
                data.data.forEach(m => {
                    html += `<label style="display:block;"><input type="checkbox" value="${m.materia_id}"> ${m.nombre_materia}</label>`;
                });
                html += '</div>';
                container.innerHTML = html;
            })
            .catch(() => container.innerHTML = '<p style="color:red;">Error al cargar materias</p>');
    });
}
document.getElementById('btnAsignarMateria').addEventListener('click', (e) => {
    e.preventDefault();
    mostrarModalAsignarMateria();
});
document.getElementById('btnAsignarGrupoConMaterias').addEventListener('click', (e) => {
    e.preventDefault();
    mostrarModalAsignarGrupo();
});
</script>
</body>
</html>