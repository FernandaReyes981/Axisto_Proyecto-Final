<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    header('Location: ../../index.php');
    exit;
}

$nombre_completo = trim(($_SESSION['nombre'] ?? '') . ' ' . ($_SESSION['apellido'] ?? ''));
if (empty($nombre_completo)) $nombre_completo = $_SESSION['correo'];

$foto_src = '';
if (!empty($_SESSION['foto'])) {
    $ruta_foto = '../../uploads/perfiles/' . $_SESSION['foto'];
    if (file_exists($ruta_foto)) $foto_src = $ruta_foto;
}
if (empty($foto_src) && file_exists('../../img/default-avatar.png')) {
    $foto_src = '../../img/default-avatar.png';
}
if (empty($foto_src)) {
    $foto_src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%237c3aed'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AXisto | ASISTENCIAS (MAESTRO)</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/maestro.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<header class="encabezado">
    <img class="logo-encabezado" src="../../img/axisto_logo.png" alt="Axisto">
    <button class="btn-toggle" id="toggleModo"><img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo"></button>
</header>
<main class="contenedor-principal">
    <div class="menu-lateral">
        <aside class="contenido-menu">
            <div class="perfil">
                <img class="foto-usuario" src="<?php echo $foto_src; ?>" alt="foto">
                <div class="bienvenida">
                    <h2>bienvenido, <?php echo htmlspecialchars($nombre_completo); ?></h2>
                </div>
            </div>
            <nav class="navegacion-menu">
                <a href="maestro.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg><span>inicio</span></a>
                <a href="maestro-asistencias.php" class="nav-link activo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg><span>asistencias</span></a>
                <a href="maestro-justificantes.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg><span>justificantes</span></a>
                <a href="maestro-perfil.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2 -2v-2"/><path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/></svg><span>perfil</span></a>
                <a href="maestro-reportes.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12"/><path d="M12 8v3"/><path d="M12 14v.01"/></svg><span>reportes</span></a>
            </nav>
            <div class="botones"><a href="../cerrar_sesion.php" class="cerrar-sesion">salir<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg></a></div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad">
            <div class="logo-facultad"><img src="../../img/FIC.png" alt="facultad"></div>
            <div class="titulo"><h2>Facultad de Informática de Culiacán</h2></div>
        </div>
        <section class="asistencias">
            <h1 class="asistencias__texto">Asistencias registradas</h1>
            <div class="filtros-asistencias">
                <div class="filtro-group">
                    <label for="filtro-carrera">Carrera</label>
                    <select id="filtro-carrera">
                        <option value="">Todas las carreras</option>
                        <?php
                        require_once "../../config/database.php";
                        $db = conectarDB();
                        $maestro_id = $_SESSION['usuario_id'];
                        $query = "SELECT DISTINCT c.id, c.nombre_carrera
                                  FROM plan_de_estudios pe
                                  JOIN carrera c ON pe.carreras_id = c.id
                                  WHERE pe.maestro_usuarios_id = ?
                                  ORDER BY c.nombre_carrera";
                        $stmt = $db->prepare($query);
                        $stmt->bind_param("i", $maestro_id);
                        $stmt->execute();
                        $res = $stmt->get_result();
                        while ($c = $res->fetch_assoc()) {
                            echo '<option value="' . $c['id'] . '">' . htmlspecialchars($c['nombre_carrera']) . '</option>';
                        }
                        $stmt->close();
                        $db->close();
                        ?>
                    </select>
                </div>
                <div class="filtro-group">
                    <label for="filtro-materia">Materia</label>
                    <select id="filtro-materia"><option value="">Todas las materias</option></select>
                </div>
                <div class="filtro-group">
                    <label for="filtro-grupo">Grupo</label>
                    <select id="filtro-grupo"><option value="">Todos los grupos</option></select>
                </div>
                <div class="filtro-group">
                    <label for="fecha-desde">Fecha desde</label>
                    <input type="date" id="fecha-desde">
                </div>
                <div class="filtro-group">
                    <label for="fecha-hasta">Fecha hasta</label>
                    <input type="date" id="fecha-hasta">
                </div>
                <div class="filtro-group">
                    <button id="btn-filtrar" class="btn-filtrar">Filtrar</button>
                </div>
                <div class="filtro-group">
                    <button id="btn-registro-manual" class="btn-manual">+ Registrar asistencia manual</button>
                </div>
            </div>
            <div id="asistencias-container"><p>Cargando asistencias...</p></div>
        </section>
    </div>
</main>

<div id="modal-manual" class="modal-qr modal-manual" style="display: none;">
    <div class="modal-qr-overlay"></div>
    <div class="modal-qr-content"><h3>Registrar asistencia manual</h3><form id="form-asistencia-manual">
        <div class="campo-form"><label>Carrera</label><select id="select-carrera" name="carrera_id" required><option value="">Cargando carreras...</option></select></div>
        <div class="campo-form"><label>Materia</label><select id="select-materia-manual" name="materia_id" required disabled><option value="">Primero seleccione una carrera</option></select></div>
        <div class="campo-form"><label>Alumno</label><select id="select-alumno" name="alumno_id" required disabled><option value="">Primero seleccione una materia</option></select></div>
        <div class="campo-form"><label>Fecha</label><input type="date" name="fecha" required></div>
        <div class="acciones-modal"><button type="submit" class="btn-guardar">Guardar asistencia</button><button type="button" id="cerrar-modal-manual" class="btn-cancelar">Cancelar</button></div>
    </form></div>
</div>

<script src="../../js/modooscuro.js"></script>
<script>
// --- Elementos del DOM ---
const carreraSelect = document.getElementById('filtro-carrera');
const materiaSelect = document.getElementById('filtro-materia');
const grupoSelect = document.getElementById('filtro-grupo');
const btnFiltrar = document.getElementById('btn-filtrar');
const fechaDesde = document.getElementById('fecha-desde');
const fechaHasta = document.getElementById('fecha-hasta');

// --- Cargar todas las materias del maestro (al inicio) ---
fetch('../propiedades/obtener_materias_maestro.php')
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success' && data.data && data.data.length) {
            materiaSelect.innerHTML = '<option value="">Todas las materias</option>';
            data.data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.id;
                opt.textContent = `${m.nombre_materia} (Semestre ${m.semestre})`;
                materiaSelect.appendChild(opt);
            });
        } else {
            materiaSelect.innerHTML = '<option value="">No hay materias</option>';
        }
    })
    .catch(err => {
        console.error('Error cargando materias:', err);
        materiaSelect.innerHTML = '<option value="">Error al cargar materias</option>';
    });

// --- Cargar todos los grupos (al inicio) ---
fetch('../propiedades/obtener_grupos.php')
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success' && data.data && data.data.length) {
            grupoSelect.innerHTML = '<option value="">Todos los grupos</option>';
            data.data.forEach(g => {
                const opt = document.createElement('option');
                opt.value = g.id;
                opt.textContent = `Año: ${g.año}, Aula: ${g.aula}`;
                grupoSelect.appendChild(opt);
            });
        } else {
            grupoSelect.innerHTML = '<option value="">No hay grupos</option>';
        }
    })
    .catch(err => {
        console.error('Error cargando grupos:', err);
        grupoSelect.innerHTML = '<option value="">Error al cargar grupos</option>';
    });

// --- Cuando cambia la carrera, actualizar materias ---
carreraSelect.addEventListener('change', function() {
    const carreraId = this.value;
    if (carreraId) {
        fetch(`../propiedades/obtener_materias_por_carrera_maestro.php?carrera_id=${carreraId}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data && data.data.length) {
                    materiaSelect.innerHTML = '<option value="">Todas las materias</option>';
                    data.data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = `${m.nombre_materia} (Semestre ${m.semestre})`;
                        materiaSelect.appendChild(opt);
                    });
                } else {
                    materiaSelect.innerHTML = '<option value="">No hay materias para esta carrera</option>';
                }
                // Actualizar grupos según la materia actual
                actualizarGrupos(carreraId, materiaSelect.value);
            })
            .catch(err => console.error('Error al cargar materias por carrera:', err));
    } else {
        // Sin carrera, restaurar todas las materias
        fetch('../propiedades/obtener_materias_maestro.php')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data && data.data.length) {
                    materiaSelect.innerHTML = '<option value="">Todas las materias</option>';
                    data.data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = `${m.nombre_materia} (Semestre ${m.semestre})`;
                        materiaSelect.appendChild(opt);
                    });
                } else {
                    materiaSelect.innerHTML = '<option value="">No hay materias</option>';
                }
                actualizarGrupos(null, materiaSelect.value);
            });
    }
});

// --- Función para actualizar grupos según carrera y materia ---
function actualizarGrupos(carreraId, materiaId) {
    if (!materiaId || materiaId === "") {
        // Sin materia seleccionada, cargar todos los grupos
        fetch('../propiedades/obtener_grupos.php')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.data && data.data.length) {
                    grupoSelect.innerHTML = '<option value="">Todos los grupos</option>';
                    data.data.forEach(g => {
                        const opt = document.createElement('option');
                        opt.value = g.id;
                        opt.textContent = `Año: ${g.año}, Aula: ${g.aula}`;
                        grupoSelect.appendChild(opt);
                    });
                } else {
                    grupoSelect.innerHTML = '<option value="">No hay grupos</option>';
                }
            })
            .catch(err => console.error('Error cargando todos los grupos:', err));
        return;
    }

    let url = `../propiedades/obtener_grupos_por_materia_maestro.php?materia_id=${materiaId}`;
    if (carreraId) url += `&carrera_id=${carreraId}`;
    fetch(url)
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success' && data.data && data.data.length) {
                grupoSelect.innerHTML = '<option value="">Todos los grupos</option>';
                data.data.forEach(g => {
                    const opt = document.createElement('option');
                    opt.value = g.id;
                    opt.textContent = `Año: ${g.año}, Aula: ${g.aula}`;
                    grupoSelect.appendChild(opt);
                });
            } else {
                grupoSelect.innerHTML = '<option value="">No hay grupos para esta materia</option>';
            }
        })
        .catch(err => console.error('Error cargando grupos por materia:', err));
}

// --- Al cambiar materia, actualizar grupos ---
materiaSelect.addEventListener('change', function() {
    actualizarGrupos(carreraSelect.value, this.value);
});

// --- Cargar asistencias (con filtros) ---
let currentPage = 1;
let limit = 10;
let totalPages = 1;

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
}

function cargarAsistencias(page) {
    const carreraId = carreraSelect.value;
    const materiaId = materiaSelect.value;
    const grupoId = grupoSelect.value;
    const desde = fechaDesde.value;
    const hasta = fechaHasta.value;

    let url = `../propiedades/obtener_asistencias_maestro.php?page=${page}&limit=${limit}`;
    if (carreraId) url += `&carrera_id=${carreraId}`;
    if (materiaId) url += `&materia_id=${materiaId}`;
    if (grupoId) url += `&grupo_id=${grupoId}`;
    if (desde) url += `&fecha_desde=${desde}`;
    if (hasta) url += `&fecha_hasta=${hasta}`;

    console.log('Cargando asistencias desde:', url);

    fetch(url)
        .then(r => r.json())
        .then(data => {
            console.log('Respuesta asistencias:', data);
            const container = document.getElementById('asistencias-container');
            if (data.status === 'success') {
                totalPages = Math.ceil(data.total / limit);
                currentPage = data.page;
                if (!data.asistencias || data.asistencias.length === 0) {
                    container.innerHTML = '<div class="no-data">No hay asistencias con los filtros seleccionados.</div>';
                    return;
                }
                let html = '<div class="tabla-asistencias"><table><thead><tr><th>Alumno</th><th>Matrícula</th><th>Fecha</th><th>Hora</th><th>Tipo</th></tr></thead><tbody>';
                data.asistencias.forEach(a => {
                    // ✅ CORRECCIÓN AQUÍ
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
                document.querySelectorAll('.btn-paginar').forEach(btn => btn.addEventListener('click', () => cargarAsistencias(parseInt(btn.dataset.page))));
                document.getElementById('limit-select')?.addEventListener('change', e => { limit = parseInt(e.target.value); cargarAsistencias(1); });
            } else {
                container.innerHTML = `<div class="error">Error: ${data.message || 'No se pudieron cargar las asistencias'}</div>`;
            }
        })
        .catch(err => {
            console.error('Error en fetch:', err);
            document.getElementById('asistencias-container').innerHTML = '<div class="error">Error de conexión con el servidor.</div>';
        });
}

btnFiltrar.addEventListener('click', () => { currentPage = 1; cargarAsistencias(1); });

// --- Modal manual ---
const btnManual = document.getElementById('btn-registro-manual');
const modalManual = document.getElementById('modal-manual');
const cerrarManual = document.getElementById('cerrar-modal-manual');
const formManual = document.getElementById('form-asistencia-manual');
const selectCarrera = document.getElementById('select-carrera');
const selectMateriaManual = document.getElementById('select-materia-manual');
const selectAlumno = document.getElementById('select-alumno');

btnManual.addEventListener('click', () => {
    modalManual.style.display = 'flex';
    selectMateriaManual.innerHTML = '<option value="">Primero seleccione una carrera</option>';
    selectMateriaManual.disabled = true;
    selectAlumno.innerHTML = '<option value="">Primero seleccione una materia</option>';
    selectAlumno.disabled = true;
    fetch('../propiedades/obtener_carreras_por_maestro.php').then(r=>r.json()).then(data=>{
        if(data.status==='success'){ selectCarrera.innerHTML='<option value="">Seleccione una carrera</option>'; data.data.forEach(c=>{const opt=document.createElement('option');opt.value=c.id;opt.textContent=c.nombre_carrera;selectCarrera.appendChild(opt);});}
    });
});
selectCarrera.addEventListener('change', () => {
    const carreraId = selectCarrera.value;
    if(!carreraId){ selectMateriaManual.innerHTML='<option value="">Primero seleccione una carrera</option>'; selectMateriaManual.disabled=true; selectAlumno.innerHTML='<option value="">Primero seleccione una materia</option>'; selectAlumno.disabled=true; return; }
    fetch(`../propiedades/obtener_materias_por_carrera_maestro.php?carrera_id=${carreraId}`).then(r=>r.json()).then(data=>{
        if(data.status==='success' && data.data.length>0){ selectMateriaManual.innerHTML='<option value="">Seleccione una materia</option>'; data.data.forEach(m=>{const opt=document.createElement('option');opt.value=m.id;opt.textContent=m.nombre_materia;selectMateriaManual.appendChild(opt);}); selectMateriaManual.disabled=false; }
        else{ selectMateriaManual.innerHTML='<option value="">No hay materias para esta carrera</option>'; selectMateriaManual.disabled=true; }
        selectAlumno.innerHTML='<option value="">Primero seleccione una materia</option>'; selectAlumno.disabled=true;
    });
});
selectMateriaManual.addEventListener('change', () => {
    const materiaId = selectMateriaManual.value;
    if(!materiaId){ selectAlumno.innerHTML='<option value="">Primero seleccione una materia</option>'; selectAlumno.disabled=true; return; }
    fetch(`../propiedades/obtener_alumnos_por_materia.php?materia_id=${materiaId}`).then(r=>r.json()).then(data=>{
        if(data.status==='success' && data.data.length>0){ selectAlumno.innerHTML='<option value="">Seleccione un alumno</option>'; data.data.forEach(a=>{const opt=document.createElement('option');opt.value=a.alumno_id;opt.textContent=`${a.nombre} ${a.apellido} (${a.matricula})`;selectAlumno.appendChild(opt);}); selectAlumno.disabled=false; }
        else{ selectAlumno.innerHTML='<option value="">No hay alumnos inscritos en esta materia</option>'; selectAlumno.disabled=true; }
    });
});
cerrarManual.addEventListener('click', () => modalManual.style.display = 'none');
modalManual.querySelector('.modal-qr-overlay').addEventListener('click', () => modalManual.style.display = 'none');
formManual.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(formManual);
    formData.delete('carrera_id');
    fetch('../propiedades/registrar_asistencia_manual.php', { method:'POST', body:formData }).then(r=>r.json()).then(data=>{ alert(data.message); if(data.status==='success'){ modalManual.style.display='none'; cargarAsistencias(1); } }).catch(()=>alert('Error al registrar'));
});

// --- Cargar asistencias al inicio ---
cargarAsistencias(1);
</script>
</body>
</html>