<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'maestro') {
    header('Location: ../../index.php');
    exit;
}
require_once "../../config/database.php";
$db = conectarDB();
$maestro_id = $_SESSION['usuario_id'];

// Obtener carreras del maestro
$carreras = [];
$query_carreras = "SELECT DISTINCT c.id, c.nombre_carrera
                   FROM plan_de_estudios pe
                   JOIN carrera c ON pe.carreras_id = c.id
                   WHERE pe.maestro_usuarios_id = ?
                   ORDER BY c.nombre_carrera";
$stmt = $db->prepare($query_carreras);
$stmt->bind_param("i", $maestro_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $carreras[] = $row;
}
$stmt->close();
$db->close();

$nombre_completo = trim(($_SESSION['nombre'] ?? '') . ' ' . ($_SESSION['apellido'] ?? ''));
if (empty($nombre_completo)) $nombre_completo = $_SESSION['correo'];

// --- CORRECCIÓN DE LA FOTO DE PERFIL ---
$foto_src = '';
if (!empty($_SESSION['foto']) && file_exists('../../uploads/perfiles/' . $_SESSION['foto'])) {
    $foto_src = '../../uploads/perfiles/' . $_SESSION['foto'];
} elseif (file_exists('../../img/default-avatar.png')) {
    $foto_src = '../../img/default-avatar.png';
} else {
    // SVG de respaldo (icono morado) – así nunca queda rota
    $foto_src = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%237c3aed'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | REPORTES AVANZADOS</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/maestro.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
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
                <div class="bienvenida"><h2>bienvenido, <?php echo htmlspecialchars($nombre_completo); ?></h2></div>
            </div>
            <nav class="navegacion-menu">
                <a href="maestro.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg><span>inicio</span></a>
                <a href="maestro-asistencias.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg><span>asistencias</span></a>
                <a href="maestro-justificantes.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg><span>justificantes</span></a>
                <a href="maestro-perfil.php" class="nav-link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2 -2v-2"/><path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/></svg><span>perfil</span></a>
                <a href="maestro-reportes.php" class="nav-link activo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12"/><path d="M12 8v3"/><path d="M12 14v.01"/></svg><span>reportes</span></a>
            </nav>
            <div class="botones"><a href="../cerrar_sesion.php" class="cerrar-sesion">salir<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg></a></div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad"><div class="logo-facultad"><img src="../../img/FIC.png" alt="facultad"></div><div class="titulo"><h2>Facultad de Informática de Culiacán</h2></div></div>

        <div class="reportes-container">
            <h1 class="reportes-titulo">Reportes de asistencia</h1>
            <!-- Filtros -->
            <div class="filtros-reportes">
                <div class="filtro-reporte">
                    <label>Carrera</label>
                    <select id="filtro-carrera">
                        <option value="">Todas las carreras</option>
                        <?php foreach ($carreras as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nombre_carrera']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filtro-reporte">
                    <label>Materia</label>
                    <select id="filtro-materia" disabled>
                        <option value="">Primero seleccione una carrera</option>
                    </select>
                </div>
                <div class="filtro-reporte">
                    <label>Grupo</label>
                    <select id="filtro-grupo" disabled>
                        <option value="">Primero seleccione una materia</option>
                    </select>
                </div>
                <div class="filtro-reporte">
                    <label>Fecha desde</label>
                    <input type="date" id="fecha-desde">
                </div>
                <div class="filtro-reporte">
                    <label>Fecha hasta</label>
                    <input type="date" id="fecha-hasta">
                </div>
                <div class="filtro-reporte">
                    <button id="btn-actualizar-grafica" class="btn-actualizar">Actualizar gráfica</button>
                </div>
            </div>
            <!-- Tipo de gráfica -->
            <div class="tipo-grafica">
                <label><input type="radio" name="tipo-grafica" value="bar" checked> Barras</label>
                <label><input type="radio" name="tipo-grafica" value="pie"> Pastel</label>
            </div>
            <div class="grafica-container" id="grafica-container">
                <canvas id="asistenciaChart" width="400" height="300"></canvas>
            </div>
            <div id="resumen-estadistico">
                <p>Cargando datos...</p>
            </div>
            <div class="exportar-opciones">
                <button id="exportar-imagen" class="btn-exportar btn-exportar-imagen">Exportar gráfica como imagen</button>
                <button id="exportar-csv" class="btn-exportar btn-exportar-csv">Exportar reporte detallado (CSV)</button>
                <button id="exportar-excel" class="btn-exportar btn-exportar-excel">Exportar reporte detallado (Excel)</button>
            </div>
        </div>
    </div>
</main>
<script src="../../js/modooscuro.js"></script>
<script>
// ==================== FILTROS EN CASCADA ====================
const carreraSelect = document.getElementById('filtro-carrera');
const materiaSelect = document.getElementById('filtro-materia');
const grupoSelect = document.getElementById('filtro-grupo');
const btnActualizar = document.getElementById('btn-actualizar-grafica');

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

carreraSelect.addEventListener('change', function() {
    const carreraId = this.value;
    cargarMaterias(carreraId);
    grupoSelect.innerHTML = '<option value="">Primero seleccione una materia</option>';
    grupoSelect.disabled = true;
});

materiaSelect.addEventListener('change', function() {
    const carreraId = carreraSelect.value;
    const materiaId = this.value;
    if (carreraId && materiaId) {
        cargarGrupos(carreraId, materiaId);
    } else {
        grupoSelect.innerHTML = '<option value="">Seleccione carrera y materia</option>';
        grupoSelect.disabled = true;
    }
});

// ==================== GRÁFICA Y EXPORTACIÓN ====================
let chartInstance = null;
let currentChartData = null;

function cargarGrafica() {
    const carreraId = carreraSelect.value;
    const materiaId = materiaSelect.value;
    const grupoId = grupoSelect.value;   // 👈 CORREGIDO: era groupId
    const fechaDesde = document.getElementById('fecha-desde').value;
    const fechaHasta = document.getElementById('fecha-hasta').value;
    const tipoGrafica = document.querySelector('input[name="tipo-grafica"]:checked').value;

    let url = `../propiedades/estadisticas_asistencia_maestro.php?`;
    if (carreraId) url += `carrera_id=${carreraId}&`;
    if (materiaId) url += `materia_id=${materiaId}&`;
    if (grupoId) url += `grupo_id=${grupoId}&`;
    if (fechaDesde) url += `fecha_desde=${fechaDesde}&`;
    if (fechaHasta) url += `fecha_hasta=${fechaHasta}&`;
    url += `_=${Date.now()}`;

    const resumenDiv = document.getElementById('resumen-estadistico');
    resumenDiv.innerHTML = '<p>Cargando datos...</p>';

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                currentChartData = data;
                const canvas = document.getElementById('asistenciaChart');
                const ctx = canvas.getContext('2d');
                if (chartInstance) chartInstance.destroy();

                if (data.materias.length === 0) {
                    resumenDiv.innerHTML = '<p>No hay materias con datos para estos filtros.</p>';
                    return;
                }

                const dataset = {
                    label: 'Porcentaje de asistencia (%)',
                    data: data.porcentajes,
                    backgroundColor: [
                        'rgba(124, 58, 237, 0.7)',
                        'rgba(20, 184, 166, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(239, 68, 68, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(139, 92, 246, 0.7)'
                    ],
                    borderColor: 'rgba(124, 58, 237, 1)',
                    borderWidth: 1
                };

                chartInstance = new Chart(ctx, {
                    type: tipoGrafica,
                    data: { labels: data.materias, datasets: [dataset] },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        scales: tipoGrafica === 'pie' ? undefined : {
                            y: { beginAtZero: true, max: 100, title: { display: true, text: 'Porcentaje (%)' }, ticks: { stepSize: 10 } },
                            x: { title: { display: true, text: 'Materias' } }
                        },
                        plugins: {
                            tooltip: { callbacks: { label: (ctx) => `${ctx.raw}%` } }
                        }
                    }
                });

                if (data.stats) {
                    resumenDiv.innerHTML = `
                        <strong>Resumen:</strong> Total alumnos: ${data.stats.total_alumnos} | 
                        Días de clase: ${data.stats.total_dias} | 
                        Asistencias totales: ${data.stats.total_asistencias} | 
                        Promedio de asistencia: ${data.stats.promedio_general}%
                    `;
                } else {
                    resumenDiv.innerHTML = '<p>Datos cargados correctamente.</p>';
                }
            } else {
                resumenDiv.innerHTML = '<p class="error">Error al cargar datos: ' + (data.message || 'desconocido') + '</p>';
            }
        })
        .catch(err => {
            console.error('Error en fetch:', err);
            resumenDiv.innerHTML = '<p class="error">Error de conexión con el servidor.</p>';
        });
}

function exportarImagen() {
    const container = document.getElementById('grafica-container');
    html2canvas(container, { scale: 2, backgroundColor: null }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'grafica_asistencias.png';
        link.href = canvas.toDataURL();
        link.click();
    }).catch(err => alert('Error al generar imagen: ' + err));
}

function exportarCSV() {
    const carreraId = carreraSelect.value;
    const materiaId = materiaSelect.value;
    const grupoId = grupoSelect.value;   // ✅ CORREGIDO: antes era groupId
    const fechaDesde = document.getElementById('fecha-desde').value;
    const fechaHasta = document.getElementById('fecha-hasta').value;

    let url = `../propiedades/exportar_reporte_detallado.php?formato=csv`;
    if (carreraId) url += `&carrera_id=${carreraId}`;
    if (materiaId) url += `&materia_id=${materiaId}`;
    if (grupoId) url += `&grupo_id=${grupoId}`;
    if (fechaDesde) url += `&fecha_desde=${fechaDesde}`;
    if (fechaHasta) url += `&fecha_hasta=${fechaHasta}`;

    window.open(url, '_blank');
}

function exportarExcel() {
    const carreraId = carreraSelect.value;
    const materiaId = materiaSelect.value;
    const grupoId = grupoSelect.value;   // ✅ CORREGIDO
    const fechaDesde = document.getElementById('fecha-desde').value;
    const fechaHasta = document.getElementById('fecha-hasta').value;

    let url = `../propiedades/exportar_reporte_detallado.php?formato=xls`;
    if (carreraId) url += `&carrera_id=${carreraId}`;
    if (materiaId) url += `&materia_id=${materiaId}`;
    if (grupoId) url += `&grupo_id=${grupoId}`;
    if (fechaDesde) url += `&fecha_desde=${fechaDesde}`;
    if (fechaHasta) url += `&fecha_hasta=${fechaHasta}`;

    window.open(url, '_blank');
}

document.addEventListener('DOMContentLoaded', () => {
    materiaSelect.disabled = true;
    grupoSelect.disabled = true;
    if (carreraSelect.value) cargarMaterias(carreraSelect.value);
    cargarGrafica();
    btnActualizar.addEventListener('click', cargarGrafica);
    document.querySelectorAll('input[name="tipo-grafica"]').forEach(radio => radio.addEventListener('change', cargarGrafica));
    document.getElementById('exportar-imagen').addEventListener('click', exportarImagen);
    document.getElementById('exportar-csv').addEventListener('click', exportarCSV);
    document.getElementById('exportar-excel').addEventListener('click', exportarExcel);
});
</script>
</body>
</html>