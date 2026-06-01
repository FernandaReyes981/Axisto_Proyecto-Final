<?php
session_start();
if (!isset($_SESSION['login']) || strtolower($_SESSION['rol']) !== 'administrador') {
    header('Location: ../../index.php');
    exit;
}
require_once "../../config/database.php";
$db = conectarDB();

$carreras = $db->query("SELECT id, nombre_carrera FROM carrera ORDER BY nombre_carrera")->fetch_all(MYSQLI_ASSOC);
$grupos = $db->query("SELECT g.id, g.año, g.aula, c.nombre_carrera FROM grupo g JOIN carrera c ON g.carrera_id = c.id ORDER BY c.nombre_carrera, g.año, g.aula")->fetch_all(MYSQLI_ASSOC);
$materias = $db->query("SELECT m.id, m.nombre_materia, cm.semestre, c.nombre_carrera FROM materia m LEFT JOIN carrera_materia cm ON m.id = cm.materia_id LEFT JOIN carrera c ON cm.carrera_id = c.id ORDER BY m.nombre_materia")->fetch_all(MYSQLI_ASSOC);
$maestros = $db->query("SELECT m.usuarios_id, m.nombre, m.apellido, m.telefono, u.correo FROM maestro m JOIN usuarios u ON m.usuarios_id = u.id ORDER BY m.nombre")->fetch_all(MYSQLI_ASSOC);
$alumnos = $db->query("SELECT a.usuarios_id, a.nombre, a.apellido, a.matricula, a.telefono, u.correo, g.año, g.aula FROM alumno a JOIN usuarios u ON a.usuarios_id = u.id LEFT JOIN grupo g ON a.grupo_id = g.id ORDER BY a.apellido")->fetch_all(MYSQLI_ASSOC);
$asignaciones = $db->query("SELECT pe.id, m.nombre_materia, ma.nombre AS maestro_nombre, ma.apellido AS maestro_apellido, c.nombre_carrera, g.año, g.aula, pe.semestre FROM plan_de_estudios pe JOIN materia m ON pe.materia_id = m.id JOIN maestro ma ON pe.maestro_usuarios_id = ma.usuarios_id JOIN carrera c ON pe.carreras_id = c.id JOIN grupo g ON pe.grupo_id = g.id ORDER BY c.nombre_carrera, m.nombre_materia")->fetch_all(MYSQLI_ASSOC);
$db->close();

function renderTableWithColumnFilters($data, $columns, $title) {
    if (empty($data)) {
        echo "<div class='no-data'>No hay registros</div>";
        return;
    }
    echo "<div class='tabla-contenedor'>";
    echo "<h3>$title</h3>";
    echo "<div class='tabla-scroll'>";
    echo "<table class='tabla-general'>";
    // Encabezados principales
    echo "<thead>";
    echo "<tr class='encabezados-principales'>";
    foreach ($columns as $col) {
        echo "<th>" . htmlspecialchars($col) . "</th>";
    }
    echo "</tr>";
    // Fila de filtros
    echo "<tr class='filtros-fila'>";
    foreach ($columns as $key => $col) {
        echo "<th class='filtro-celda'>";
        echo "<input type='text' class='filtro-columna' data-columna='$key' placeholder='Filtrar...'>";
        echo "</th>";
    }
    echo "</tr>";
    echo "</thead><tbody>";
    foreach ($data as $row) {
        echo "<tr>";
        foreach ($columns as $key => $label) {
            echo "<td>" . htmlspecialchars($row[$key] ?? '') . "</td>";
        }
        echo "</tr>";
    }
    echo "</tbody></table></div></div>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AXisto | CONSULTAR ALTAS</title>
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
                <a href="admin_maestros.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 19h-3a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v11a1 1 0 0 1 -1 1"/><path d="M12 14a2 2 0 1 0 4.001 -.001a2 2 0 0 0 -4.001 .001"/><path d="M17 19a2 2 0 0 0 -2 -2h-2a2 2 0 0 0 -2 2"/></svg><span>panel maestros</span></a>
                <a href="admin_alumnos.php" class="menu-lateral__navegacion__link"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6"/><path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4"/></svg><span>panel alumnos</span></a>
                <a href="admin_consultas.php" class="menu-lateral__navegacion__link menu-lateral__navegacion__link--activo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><circle cx="10" cy="14" r="3"/><line x1="12.5" y1="16.5" x2="15" y2="19"/></svg><span>consultar altas</span></a>
            </nav>
            <div class="botones"><a href="../cerrar_sesion.php" class="cerrar-sesion">salir<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2a4 4 0 0 1 4 4v12a4 4 0 0 1 -4 4a1 1 0 0 1 -.117 -1.993l.117 -.007a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2a1 1 0 0 1 0 -2m-8 16a4 4 0 1 1 -8 0v-12a4 4 0 1 1 8 0v5h4.585l-1.292 -1.293a1 1 0 0 1 -.083 -1.32l.083 -.094a1 1 0 0 1 1.414 0l3 3l.097 .112l.071 .11l.031 .062l.034 .081l.024 .076l.03 .148l.006 .118l-.004 .085l-.016 .116l-.03 .111l-.044 .111l-.052 .098l-.074 .104l-.073 .082l-3 3a1 1 0 0 1 -1.414 -1.414l1.292 -1.293h-4.585z"/></svg></a></div>
        </aside>
    </div>
    <div class="contenido-principal">
        <div class="facultad"><img class="facultad__logo" src="/img/FIC.png" alt="facultad"><div class="facultad__titulo"><h2>Facultad de Informática de Culiacán</h2></div></div>
        <div class="reportes-container">
            <h1 class="consultas-titulo">Consultar todas las altas</h1>
            <?php renderTableWithColumnFilters($carreras, ['id' => 'ID', 'nombre_carrera' => 'Nombre de la Carrera'], 'Carreras'); ?>
            <?php renderTableWithColumnFilters($grupos, ['id' => 'ID', 'año' => 'Año', 'aula' => 'Aula', 'nombre_carrera' => 'Carrera'], 'Grupos'); ?>
            <?php renderTableWithColumnFilters($materias, ['id' => 'ID', 'nombre_materia' => 'Materia', 'semestre' => 'Semestre', 'nombre_carrera' => 'Carrera'], 'Materias'); ?>
            <?php renderTableWithColumnFilters($maestros, ['usuarios_id' => 'ID', 'nombre' => 'Nombre', 'apellido' => 'Apellido', 'telefono' => 'Teléfono', 'correo' => 'Correo'], 'Maestros'); ?>
            <?php renderTableWithColumnFilters($alumnos, ['usuarios_id' => 'ID', 'nombre' => 'Nombre', 'apellido' => 'Apellido', 'matricula' => 'Matrícula', 'telefono' => 'Teléfono', 'correo' => 'Correo', 'año' => 'Año', 'aula' => 'Aula'], 'Alumnos'); ?>
            <?php renderTableWithColumnFilters($asignaciones, ['id' => 'ID', 'nombre_materia' => 'Materia', 'maestro_nombre' => 'Maestro', 'maestro_apellido' => 'Apellido', 'nombre_carrera' => 'Carrera', 'año' => 'Año', 'aula' => 'Aula', 'semestre' => 'Semestre'], 'Asignaciones (Materias - Maestros - Grupos)'); ?>
        </div>
    </div>
</main>
<script src="/js/modooscuro.js"></script>
<script>
// Aplicar filtros por columna en cada tabla
document.querySelectorAll('.tabla-general').forEach(table => {
    const inputs = table.querySelectorAll('.filtro-columna');
    const rows = table.querySelectorAll('tbody tr');
    inputs.forEach((input, idx) => {
        input.addEventListener('keyup', () => {
            const filtros = Array.from(inputs).map(inp => inp.value.toLowerCase());
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                let visible = true;
                cells.forEach((cell, i) => {
                    if (filtros[i] && !cell.innerText.toLowerCase().includes(filtros[i])) {
                        visible = false;
                    }
                });
                row.style.display = visible ? '' : 'none';
            });
        });
    });
});
</script>
</body>
</html>