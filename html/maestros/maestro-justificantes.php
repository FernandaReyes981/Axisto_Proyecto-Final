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
    <title>AXisto | JUSTIFICANTES</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/maestro.css">
    <link rel="stylesheet" href="../../css/global.css">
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
                <a href="maestro.php" class="nav-link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12l-2 0l9 -9l9 9l-2 0"/>
                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/>
                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/>
                    </svg>
                    <span>inicio</span>
                </a>
                <a href="maestro-asistencias.php" class="nav-link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18"/>
                        <path d="M20 18v3"/>
                        <path d="M16 16v5"/>
                        <path d="M12 13v8"/>
                        <path d="M8 16v5"/>
                        <path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/>
                    </svg>
                    <span>asistencias</span>
                </a>
                <a href="maestro-justificantes.php" class="nav-link activo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/>
                        <path d="M18 14v4h4"/>
                        <path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/>
                        <path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/>
                        <path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                        <path d="M8 11h4"/>
                        <path d="M8 15h3"/>
                    </svg>
                    <span>justificantes</span>
                </a>
                <a href="maestro-perfil.php" class="nav-link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                        <path d="M4 8v-2a2 2 0 0 1 2 -2h2"/>
                        <path d="M4 16v2a2 2 0 0 0 2 2h2"/>
                        <path d="M16 4h2a2 2 0 0 1 2 2v2"/>
                        <path d="M16 20h2a2 2 0 0 0 2 -2v-2"/>
                        <path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/>
                    </svg>
                    <span>perfil</span>
                </a>
                <a href="maestro-reportes.php" class="nav-link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12"/>
                        <path d="M12 8v3"/>
                        <path d="M12 14v.01"/>
                    </svg>
                    <span>reportes</span>
                </a>
            </nav>
            <div class="botones">
                <a href="../cerrar_sesion.php" class="cerrar-sesion">salir
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/>
                    </svg>
                </a>
            </div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad">
            <div class="logo-facultad"><img src="../../img/FIC.png" alt="facultad"></div>
            <div class="titulo"><h2>Facultad de Informática de Culiacán</h2></div>
        </div>
        <section class="justificante">
            <h1 class="justificante__texto">Justificantes recibidos</h1>
            <div id="justificantes-container"><p>Cargando...</p></div>
        </section>
    </div>
</main>
<script src="../../js/modooscuro.js"></script>
<script>
let currentPage = 1;
const limit = 10;
let totalPages = 1;
function escapeHtml(str){ if(!str) return ''; return str.replace(/[&<>]/g, m=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[m])); }
function cargarJustificantes(page){
    fetch(`../propiedades/obtener_justificantes_maestro.php?page=${page}&limit=${limit}`)
        .then(r=>r.json())
        .then(data=>{
            const container=document.getElementById('justificantes-container');
            totalPages=Math.ceil(data.total/limit);
            currentPage=data.page;
            if(data.data.length===0){ container.innerHTML='<p class="no-data">No hay justificantes.</p>'; return; }
            const pendientes=data.data.filter(j=>j.estado==='pendiente');
            const aprobados=data.data.filter(j=>j.estado==='aprobado');
            const rechazados=data.data.filter(j=>j.estado==='rechazado');
            function renderTabla(lista,titulo){
                if(lista.length===0) return `<div><h2>${titulo}</h2><p>No hay justificantes ${titulo.toLowerCase()}.</p></div>`;
                let tabla=`<div><h2>${titulo}</h2><div class="justificantes-container"><table class="tabla-justificantes"><thead><tr><th>Alumno</th><th>Grupo</th><th>Materia</th><th>Fecha falta</th><th>Motivo</th><th>Archivo</th><th>Acciones</th></tr></thead><tbody>`;
                lista.forEach(j=>{
                    let archivoLink=j.archivo?`<a href="../../uploads/justificantes/${j.archivo}" target="_blank" class="btn-ver-archivo">Ver</a>`:'Ninguno';
                    let acciones='';
                    if(j.estado==='pendiente') acciones=`<div class="acciones-wrapper"><button class="btn-aprobar" data-id="${j.id}">Aprobar</button><button class="btn-rechazar" data-id="${j.id}">Rechazar</button></div>`;
                    else acciones=j.estado==='aprobado'?'Aprobado':'Rechazado';
                    tabla+=`<tr>
                        <td>${escapeHtml(j.alumno_nombre)} ${escapeHtml(j.alumno_apellido)}</td>
                        <td>${j.año}° - Aula ${j.aula}</td>
                        <td>${escapeHtml(j.nombre_materia)}</td>
                        <td>${j.fecha_falta}</td>
                        <td>${escapeHtml(j.motivo)}</td>
                        <td>${archivoLink}</td>
                        <td>${acciones}</td>
                    </tr>`;
                });
                tabla+='</tbody></table></div></div>';
                return tabla;
            }
            let html=renderTabla(pendientes,'Pendientes')+renderTabla(aprobados,'Aprobados')+renderTabla(rechazados,'Rechazados');
            html+='<div class="pagination">';
            if(currentPage>1) html+=`<button class="btn-paginar" data-page="${currentPage-1}">Anterior</button>`;
            html+=`<span>Página ${currentPage} de ${totalPages}</span>`;
            if(currentPage<totalPages) html+=`<button class="btn-paginar" data-page="${currentPage+1}">Siguiente</button>`;
            html+='</div>';
            container.innerHTML=html;
            document.querySelectorAll('.btn-aprobar').forEach(btn=>btn.addEventListener('click',()=>cambiarEstado(btn.dataset.id,'aprobar')));
            document.querySelectorAll('.btn-rechazar').forEach(btn=>btn.addEventListener('click',()=>cambiarEstado(btn.dataset.id,'rechazar')));
            document.querySelectorAll('.btn-paginar').forEach(btn=>btn.addEventListener('click',()=>cargarJustificantes(parseInt(btn.dataset.page))));
        })
        .catch(()=>document.getElementById('justificantes-container').innerHTML='<p class="error">Error al cargar justificantes.</p>');
}
function cambiarEstado(id,accion){
    fetch('../propiedades/'+accion+'_justificante.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id='+id})
        .then(r=>r.json())
        .then(data=>{alert(data.message); if(data.status==='success') cargarJustificantes(currentPage);})
        .catch(()=>alert('Error al procesar'));
}
document.addEventListener('DOMContentLoaded',()=>cargarJustificantes(1));
</script>
</body>
</html>