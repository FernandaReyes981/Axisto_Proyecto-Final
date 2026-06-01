<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'alumno') {
    header('Location: ../../index.php');
    exit;
}
require_once "../../config/database.php";

// Obtener nombre completo y foto desde sesión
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
$db = conectarDB();
$alumno_id = $_SESSION['usuario_id'];

$query_materias = "SELECT m.id, m.nombre_materia FROM alumno_materia am JOIN materia m ON am.materia_id = m.id WHERE am.alumno_id = ?";
$stmt = $db->prepare($query_materias);
$stmt->bind_param("i", $alumno_id);
$stmt->execute();
$result_materias = $stmt->get_result();
$materias = [];
while ($row = $result_materias->fetch_assoc()) {
    $materias[] = $row;
}
$stmt->close();
$db->close();

$mensaje_exito = isset($_GET['exito']) ? 'Justificante enviado correctamente.' : '';
$mensaje_error = isset($_GET['error']) ? htmlspecialchars(urldecode($_GET['error'])) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | JUSTIFICANTES</title>
    <link rel="shortcut icon" href="../../img/axisto_ico.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/normalize.css">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/alumno.css">
</head>
<body>
<script>if(localStorage.getItem('modo')==='oscuro') document.body.classList.add('modo-oscuro');</script>
<header class="encabezado">
    <img class="encabezado__logo" src="../../img/axisto_logo.png" alt="Axisto">
    <button class="btn-toggle" id="toggleModo">
        <img src="https://cdn-icons-png.flaticon.com/512/6714/6714978.png" alt="Modo" id="iconoModo">
    </button>
</header>
<main class="contenedor">
    <div class="menu-lateral">
        <aside class="menu-lateral__contenido">
            <div class="perfil">
                <img class="perfil__foto" src="<?php echo $foto_src; ?>" alt="foto de perfil">
                <div class="perfil__bienvenida">
                    <h3>bienvenido, <?php echo htmlspecialchars($nombre_completo); ?></h3>
                </div>
            </div>
            <nav class="menu-lateral__navegacion">
                <a href="alumno.php" class="menu-lateral__navegacion__link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                    <span>inicio</span>
                </a>
                <a href="alumno-asistencias.php" class="menu-lateral__navegacion__link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg>
                    <span>asistencias</span>
                </a>
                <a href="alumno-justificante.php" class="menu-lateral__navegacion__link menu-lateral__navegacion__link--activo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2"/><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg>
                    <span>justificantes</span>
                </a>
                <a href="alumno-perfil.php" class="menu-lateral__navegacion__link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2 -2v-2"/><path d="M8 16a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2"/></svg>
                    <span>perfil</span>
                </a>
            </nav>
            <div class="botones">
                <a href="../cerrar_sesion.php" class="cerrar-sesion">salir
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg>
                </a>
            </div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad">
            <img class="facultad__logo" src="../../img/FIC.png" alt="facultad">
            <div class="facultad__titulo">
                <h2>Facultad de Informática de Culiacán</h2>
                <h3>Justificantes</h3>
            </div>
        </div>
        <div class="justificante-grid">
            <div class="justificante-formulario-card">
                <h2 class="justificante-card-titulo">Solicitar justificante</h2>
                <?php if ($mensaje_exito): ?>
                    <div class="alert exito"><?php echo $mensaje_exito; ?></div>
                <?php endif; ?>
                <?php if ($mensaje_error): ?>
                    <div class="alert error"><?php echo $mensaje_error; ?></div>
                <?php endif; ?>
                <form method="POST" action="../propiedades/enviar_justificante.php" enctype="multipart/form-data" class="justificante-form">
                    <div class="campo-form">
                        <label>Fecha de falta</label>
                        <input type="date" name="fecha_falta" required>
                    </div>
                    <div class="campo-form">
                        <label>Materia</label>
                        <select name="materia_id" required>
                            <option value="">Selecciona una materia</option>
                            <?php foreach ($materias as $materia): ?>
                                <option value="<?php echo $materia['id']; ?>"><?php echo htmlspecialchars($materia['nombre_materia']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo-form">
                        <label>Motivo</label>
                        <textarea name="motivo" rows="4" placeholder="Describe el motivo de tu falta..." required></textarea>
                    </div>
                    <div class="campo-form">
                        <label>Adjuntar comprobante (PDF, JPG, PNG - máx. 10MB)</label>
                        <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <button type="submit" class="btn-enviar-justificante">Enviar justificante</button>
                </form>
            </div>
            <div class="justificante-lista-card">
                <h2 class="justificante-card-titulo">Mis justificantes enviados</h2>
                <div id="justificantes-container"><p>Cargando...</p></div>
            </div>
        </div>
    </div>
</main>
<script src="../../js/modooscuro.js"></script>
<script>
let currentPage = 1;
let limit = 10;
let totalPages = 1;

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
}

function cargarJustificantes(page) {
    fetch(`../propiedades/obtener_justificantes_alumno.php?page=${page}&limit=${limit}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('justificantes-container');
            if (data.status === 'success') {
                totalPages = Math.ceil(data.total / limit);
                currentPage = data.page;
                if (data.data.length === 0) {
                    container.innerHTML = '<p class="no-data">No has enviado ningún justificante.</p>';
                    return;
                }
                let html = '<div class="justificantes-tabla-wrapper"><table class="tabla-justificantes">';
                html += '<thead><tr><th>Materia</th><th>Fecha falta</th><th>Motivo</th><th>Estado</th><th>Fecha envío</th></tr></thead><tbody>';
                data.data.forEach(j => {
                    let estadoClass = '', estadoTexto = '';
                    if (j.estado === 'pendiente') {
                        estadoClass = 'estado-pendiente';
                        estadoTexto = 'Pendiente';
                    } else if (j.estado === 'aprobado') {
                        estadoClass = 'estado-aprobado';
                        estadoTexto = 'Aprobado';
                    } else {
                        estadoClass = 'estado-rechazado';
                        estadoTexto = 'Rechazado';
                    }
                    html += `<tr>
                        <td>${escapeHtml(j.nombre_materia)}</td>
                        <td>${j.fecha_falta}</td>
                        <td>${escapeHtml(j.motivo.substring(0, 60))}${j.motivo.length > 60 ? '…' : ''}</td>
                        <td><span class="estado-badge ${estadoClass}">${estadoTexto}</span></td>
                        <td>${j.fecha_envio}</td>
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
                document.querySelectorAll('.btn-paginar').forEach(btn => btn.addEventListener('click', () => cargarJustificantes(parseInt(btn.dataset.page))));
                document.getElementById('limit-select').addEventListener('change', (e) => {
                    limit = parseInt(e.target.value);
                    currentPage = 1;
                    cargarJustificantes(1);
                });
            } else {
                container.innerHTML = '<p class="error">Error al cargar justificantes.</p>';
            }
        })
        .catch(() => container.innerHTML = '<p class="error">Error de conexión.</p>');
}
document.addEventListener('DOMContentLoaded', () => cargarJustificantes(1));
</script>
</body>
</html>